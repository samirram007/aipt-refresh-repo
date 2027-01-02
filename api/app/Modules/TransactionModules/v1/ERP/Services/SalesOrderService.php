<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use App\Modules\TransactionModules\v1\Integrations\Events\EventEnvelope;
use App\Modules\TransactionModules\v1\Integrations\Events\OutboxRecorder;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesOrderService
{
    public function __construct(
        private CompanyService $companies,
        private FiscalYearService $fiscalYears,
        private InventoryService $inventory,
        private OutboxRecorder $outbox,
    ) {}

    public function find(string $tenantId, string $id): ?array
    {
        $db = DB::connection('company');
        $order = $db->table('erp_sales_orders')->where('tenant_id', $tenantId)->where('id', $id)->first();

        if (! $order) {
            return null;
        }

        $items = $db->table('erp_sales_order_items')->where('sales_order_id', $id)->get()->map(fn ($i) => (array) $i)->all();

        return array_merge((array) $order, ['items' => $items]);
    }

    public function createFromRequest(string $tenantId, string $companyId, array $data, ?string $idempotencyKey = null, string $userId = '', ?string $correlationId = null): array
    {
        $this->companies->assertAccessible($tenantId, $companyId);
        $db = DB::connection('company');

        if ($idempotencyKey) {
            $existing = $db->table('erp_sales_orders')->where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return $this->find($tenantId, $existing->id);
            }
        }

        return $db->transaction(function () use ($db, $tenantId, $companyId, $data, $idempotencyKey, $userId, $correlationId) {
            $fy = $this->fiscalYears->assertOpen($tenantId, $companyId, $data['fiscal_year_id'] ?? null);

            $customer = $db->table('erp_customers')
                ->where('tenant_id', $tenantId)->where('company_id', $companyId)
                ->where('id', $data['customer_id'] ?? '')->first();

            if (! $customer) {
                abort(422, 'Customer is not valid for the selected company.');
            }
            if ($customer->status !== 'active') {
                abort(422, 'Customer is blocked.');
            }

            $rawItems = $data['items'] ?? [];
            if (count($rawItems) === 0) {
                abort(422, 'At least one item is required.');
            }

            $subtotalCents = 0;
            $discountCents = 0;
            $taxCents = 0;
            $lines = [];

            foreach ($rawItems as $item) {
                $product = $db->table('erp_products')
                    ->where('tenant_id', $tenantId)->where('company_id', $companyId)
                    ->where('id', $item['product_id'] ?? '')->where('is_active', true)->first();

                if (! $product) {
                    abort(422, 'Product is not valid for the selected company.');
                }

                $quantity = (float) ($item['quantity'] ?? 0);
                if ($quantity <= 0) {
                    abort(422, 'Item quantity must be greater than zero.');
                }

                $unitPrice = $item['unit_price'] ?? $product->unit_price;
                if ((float) $unitPrice < 0) {
                    abort(422, 'Unit price cannot be negative.');
                }

                $discount = (float) ($item['discount_percent'] ?? 0);
                if ($discount < 0 || $discount > 100) {
                    abort(422, 'Discount must be between 0 and 100.');
                }

                $taxRate = (float) ($item['tax_rate'] ?? $product->tax_rate);
                $gross = Money::multiply($unitPrice, $quantity);
                $discountAmount = Money::percentOf($gross, $discount);
                $net = Money::fromCents(Money::toCents($gross) - Money::toCents($discountAmount));
                $taxAmount = Money::percentOf($net, $taxRate);
                $lineTotal = Money::sum([$net, $taxAmount]);

                $subtotalCents += Money::toCents($gross);
                $discountCents += Money::toCents($discountAmount);
                $taxCents += Money::toCents($taxAmount);

                $lines[] = [
                    'id' => (string) Str::uuid7(),
                    'product_id' => $product->id,
                    'description' => $item['description'] ?? $product->name,
                    'quantity' => $quantity,
                    'unit_price' => Money::normalize($unitPrice),
                    'discount_percent' => number_format($discount, 2, '.', ''),
                    'tax_rate' => number_format($taxRate, 2, '.', ''),
                    'line_total' => $lineTotal,
                ];
            }

            $totalCents = $subtotalCents - $discountCents + $taxCents;

            if ((float) $customer->credit_limit > 0) {
                $projected = Money::toCents($customer->outstanding_balance) + $totalCents;
                if ($projected > Money::toCents($customer->credit_limit)) {
                    abort(422, 'Credit limit exceeded.');
                }
            }

            $this->inventory->reserve($tenantId, $companyId, $lines);

            $orderId = (string) Str::uuid7();
            $orderNumber = $data['order_number'] ?? 'SO-'.strtoupper(substr($orderId, 0, 8));

            $order = [
                'id' => $orderId,
                'tenant_id' => $tenantId,
                'company_id' => $companyId,
                'fiscal_year_id' => $fy->id,
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'crm_opportunity_id' => $data['crm_opportunity_id'] ?? null,
                'crm_quotation_id' => $data['crm_quotation_id'] ?? null,
                'status' => 'confirmed',
                'subtotal' => Money::fromCents($subtotalCents),
                'discount_amount' => Money::fromCents($discountCents),
                'tax_amount' => Money::fromCents($taxCents),
                'total' => Money::fromCents($totalCents),
                'currency' => $data['currency'] ?? 'USD',
                'idempotency_key' => $idempotencyKey,
                'notes' => $data['notes'] ?? null,
                'confirmed_at' => now(),
                'created_by' => $userId ?: null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $db->table('erp_sales_orders')->insert($order);

            foreach ($lines as $line) {
                $db->table('erp_sales_order_items')->insert(array_merge($line, [
                    'sales_order_id' => $orderId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }

            $eventPayload = [
                'sales_order_id' => $orderId,
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'status' => 'confirmed',
                'total' => $order['total'],
                'crm_opportunity_id' => $order['crm_opportunity_id'],
                'crm_quotation_id' => $order['crm_quotation_id'],
            ];

            $this->outbox->record(EventEnvelope::make(
                'sales_order.created', $tenantId, $companyId, 'sales_order', $orderId, $eventPayload, $correlationId,
            ));
            $this->outbox->record(EventEnvelope::make(
                'sales_order.confirmed', $tenantId, $companyId, 'sales_order', $orderId, $eventPayload, $correlationId,
            ));

            return $this->find($tenantId, $orderId);
        });
    }

    public function cancel(string $tenantId, string $id): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $id) {
            $order = $this->find($tenantId, $id);
            if (! $order) {
                abort(404, 'Sales order not found.');
            }
            if ($order['status'] === 'cancelled') {
                return $order;
            }

            $this->inventory->release($tenantId, $order['company_id'], $order['items']);

            $db->table('erp_sales_orders')->where('id', $id)->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'updated_at' => now(),
            ]);

            $this->outbox->record(EventEnvelope::make(
                'sales_order.cancelled', $tenantId, $order['company_id'], 'sales_order', $id,
                ['sales_order_id' => $id, 'customer_id' => $order['customer_id'], 'status' => 'cancelled', 'crm_opportunity_id' => $order['crm_opportunity_id']],
            ));

            return $this->find($tenantId, $id);
        });
    }

    public function fulfill(string $tenantId, string $id): array
    {
        $db = DB::connection('company');

        return $db->transaction(function () use ($db, $tenantId, $id) {
            $order = $this->find($tenantId, $id);
            if (! $order) {
                abort(404, 'Sales order not found.');
            }

            $db->table('erp_sales_orders')->where('id', $id)->update([
                'status' => 'fulfilled',
                'fulfilled_at' => now(),
                'updated_at' => now(),
            ]);

            $this->outbox->record(EventEnvelope::make(
                'sales_order.fulfilled', $tenantId, $order['company_id'], 'sales_order', $id,
                ['sales_order_id' => $id, 'customer_id' => $order['customer_id'], 'status' => 'fulfilled', 'crm_opportunity_id' => $order['crm_opportunity_id']],
            ));

            return $this->find($tenantId, $id);
        });
    }
}
