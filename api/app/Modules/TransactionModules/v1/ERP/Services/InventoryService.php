<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Modules\TransactionModules\v1\Integrations\Events\EventEnvelope;
use App\Modules\TransactionModules\v1\Integrations\Events\OutboxRecorder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    public function __construct(private OutboxRecorder $outbox) {}

    public function availability(string $tenantId, string $companyId, ?string $productId = null): array
    {
        $query = DB::connection('company')->table('erp_inventory')
            ->where('tenant_id', $tenantId)
            ->where('company_id', $companyId);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        $rows = $query->get();
        $grouped = [];

        foreach ($rows as $row) {
            $id = $row->product_id;
            $grouped[$id] ??= [
                'product_id' => $id,
                'quantity_on_hand' => '0.000',
                'quantity_reserved' => '0.000',
                'available_quantity' => 0.0,
                'reorder_level' => '0.000',
                'warehouses' => [],
            ];
            $available = (float) $row->quantity_on_hand - (float) $row->quantity_reserved;
            $grouped[$id]['quantity_on_hand'] = number_format((float) $grouped[$id]['quantity_on_hand'] + (float) $row->quantity_on_hand, 3, '.', '');
            $grouped[$id]['quantity_reserved'] = number_format((float) $grouped[$id]['quantity_reserved'] + (float) $row->quantity_reserved, 3, '.', '');
            $grouped[$id]['available_quantity'] += $available;
            $grouped[$id]['reorder_level'] = $row->reorder_level;
            $grouped[$id]['warehouses'][] = [
                'warehouse_id' => $row->warehouse_id,
                'available_quantity' => $available,
            ];
        }

        return array_values($grouped);
    }

    public function availableForProduct(string $tenantId, string $companyId, string $productId): float
    {
        $rows = $this->availability($tenantId, $companyId, $productId);

        return (float) ($rows[0]['available_quantity'] ?? 0);
    }

    public function setStock(string $tenantId, string $companyId, string $warehouseId, string $productId, float $onHand): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $companyId, $warehouseId, $productId, $onHand) {
            $row = $db->table('erp_inventory')
                ->where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->first();

            if ($row) {
                $db->table('erp_inventory')->where('id', $row->id)->update([
                    'quantity_on_hand' => $onHand,
                    'updated_at' => now(),
                ]);
                $row = (object) array_merge((array) $row, ['quantity_on_hand' => $onHand]);
            } else {
                $row = (object) [
                    'id' => (string) Str::uuid7(),
                    'tenant_id' => $tenantId,
                    'company_id' => $companyId,
                    'warehouse_id' => $warehouseId,
                    'product_id' => $productId,
                    'quantity_on_hand' => $onHand,
                    'quantity_reserved' => 0,
                    'reorder_level' => 0,
                ];
                $db->table('erp_inventory')->insert(array_merge((array) $row, ['created_at' => now(), 'updated_at' => now()]));
            }

            $available = (float) $row->quantity_on_hand - (float) $row->quantity_reserved;
            $eventType = $available <= (float) $row->reorder_level ? 'inventory.low_stock' : 'inventory.availability_changed';

            $this->outbox->record(EventEnvelope::make(
                $eventType, $tenantId, $companyId, 'inventory', $productId,
                ['product_id' => $productId, 'available_quantity' => $available, 'warehouse_id' => $warehouseId],
            ));

            return (array) $row;
        });
    }

    /**
     * Reserve stock for all lines. Throws when available stock is insufficient.
     */
    public function reserve(string $tenantId, string $companyId, array $lines): void
    {
        $db = DB::connection('company');

        foreach ($lines as $line) {
            $productId = $line['product_id'];
            $required = (float) $line['quantity'];

            $product = $db->table('erp_products')
                ->where('tenant_id', $tenantId)->where('company_id', $companyId)->where('id', $productId)->first();

            if ($product && $product->is_service) {
                continue;
            }

            $rows = $db->table('erp_inventory')
                ->where('tenant_id', $tenantId)->where('company_id', $companyId)
                ->where('product_id', $productId)->orderBy('warehouse_id')->lockForUpdate()->get();

            // If inventory is not tracked for the product yet, allow the order.
            if ($rows->isEmpty()) {
                continue;
            }

            $available = $rows->sum(fn ($r) => (float) $r->quantity_on_hand - (float) $r->quantity_reserved);

            if ($available < $required) {
                abort(422, "Insufficient stock for product {$productId}.");
            }

            $remaining = $required;
            foreach ($rows as $row) {
                $rowAvailable = (float) $row->quantity_on_hand - (float) $row->quantity_reserved;
                $take = min($rowAvailable, $remaining);
                if ($take <= 0) {
                    continue;
                }
                $db->table('erp_inventory')->where('id', $row->id)->update([
                    'quantity_reserved' => (float) $row->quantity_reserved + $take,
                    'updated_at' => now(),
                ]);
                $remaining -= $take;
            }
        }
    }

    public function release(string $tenantId, string $companyId, array $lines): void
    {
        $db = DB::connection('company');

        foreach ($lines as $line) {
            $rows = $db->table('erp_inventory')
                ->where('tenant_id', $tenantId)->where('company_id', $companyId)
                ->where('product_id', $line['product_id'])->get();
            $remaining = (float) $line['quantity'];
            foreach ($rows as $row) {
                $take = min((float) $row->quantity_reserved, $remaining);
                if ($take <= 0) {
                    continue;
                }
                $db->table('erp_inventory')->where('id', $row->id)->update([
                    'quantity_reserved' => (float) $row->quantity_reserved - $take,
                    'updated_at' => now(),
                ]);
                $remaining -= $take;
            }
        }
    }
}
