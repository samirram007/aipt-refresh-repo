<?php

namespace App\Modules\TenantTransactional\v1\ERP\Services;

use App\Modules\TenantTransactional\v1\Integrations\Events\EventEnvelope;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxRecorder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeliveryService
{
    public function __construct(private OutboxRecorder $outbox) {}

    public function create(string $tenantId, string $salesOrderId, array $data = []): array
    {
        $db = DB::connection('tenant');
        $order = $db->table('erp_sales_orders')->where('tenant_id', $tenantId)->where('id', $salesOrderId)->first();
        if (! $order) {
            abort(404, 'Sales order not found.');
        }

        $id = (string) Str::uuid7();
        $record = [
            'id' => $id,
            'tenant_id' => $tenantId,
            'company_id' => $order->company_id,
            'sales_order_id' => $salesOrderId,
            'delivery_number' => $data['delivery_number'] ?? 'DEL-'.strtoupper(substr($id, 0, 8)),
            'status' => 'pending',
            'tracking_number' => $data['tracking_number'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $db->table('erp_deliveries')->insert($record);

        return (array) $record;
    }

    public function updateStatus(string $tenantId, string $id, string $status, ?string $reason = null): array
    {
        $db = DB::connection('tenant');
        $delivery = $db->table('erp_deliveries')->where('tenant_id', $tenantId)->where('id', $id)->first();
        if (! $delivery) {
            abort(404, 'Delivery not found.');
        }

        $order = $db->table('erp_sales_orders')->where('id', $delivery->sales_order_id)->first();
        $now = now();
        $updates = ['status' => $status, 'updated_at' => $now];
        if ($status === 'dispatched') {
            $updates['dispatched_at'] = $now;
        } elseif ($status === 'delivered') {
            $updates['delivered_at'] = $now;
        } elseif ($status === 'failed') {
            $updates['failure_reason'] = $reason;
        }

        $db->transaction(function () use ($db, $tenantId, $id, $delivery, $order, $status, $reason, $updates) {
            $db->table('erp_deliveries')->where('id', $id)->update($updates);

            $this->outbox->record(EventEnvelope::make(
                "delivery.{$status}", $tenantId, $delivery->company_id, 'delivery', $id,
                [
                    'delivery_id' => $id,
                    'sales_order_id' => $delivery->sales_order_id,
                    'customer_id' => $order->customer_id ?? null,
                    'status' => $status,
                    'reason' => $reason,
                    'crm_opportunity_id' => $order->crm_opportunity_id ?? null,
                ],
            ));
        });

        return (array) $db->table('erp_deliveries')->where('id', $id)->first();
    }
}
