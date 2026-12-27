<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Events;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * CRM read-model consumer. It consumes ERP events and updates CRM timeline
 * entries and cached references. Duplicate events are ignored through the inbox.
 */
class CrmEventConsumer
{
    public function __invoke(EventEnvelope $event): void
    {
        if (! Str::startsWith($event->eventType, ['customer.', 'sales_order.', 'invoice.', 'payment.', 'inventory.', 'delivery.'])) {
            return;
        }

        $connection = DB::connection('tenant');
        $consumer = static::class;

        $alreadyProcessed = $connection->table('integration_inbox')
            ->where('event_id', $event->eventId)
            ->where('consumer', $consumer)
            ->exists();

        if ($alreadyProcessed) {
            return;
        }

        $title = $this->titleFor($event);
        $type = explode('.', $event->eventType)[0];
        $payload = $event->payload;

        $connection->transaction(function () use ($connection, $event, $consumer, $title, $type, $payload) {
            $connection->table('integration_inbox')->insert([
                'id' => (string) Str::uuid7(),
                'event_id' => $event->eventId,
                'consumer' => $consumer,
                'tenant_id' => $event->tenantId,
                'company_id' => $event->companyId,
                'event_type' => $event->eventType,
                'status' => 'processed',
                'attempts' => 1,
                'processed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $customerId = $payload['customer_id'] ?? ($event->aggregateType === 'customer' ? $event->aggregateId : null);

            $connection->table('crm_timeline_entries')->insert([
                'id' => (string) Str::uuid7(),
                'tenant_id' => $event->tenantId,
                'company_id' => $event->companyId,
                'erp_customer_id' => $customerId,
                'type' => $type,
                'title' => $title,
                'description' => $payload['description'] ?? null,
                'occurred_at' => $event->occurredAt,
                'source' => 'erp',
                'reference_type' => $event->aggregateType,
                'reference_id' => $event->aggregateId,
                'metadata' => json_encode($event->toArray()),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (Str::startsWith($event->eventType, 'sales_order.') && ! empty($payload['crm_opportunity_id'])) {
                $connection->table('crm_opportunities')
                    ->where('tenant_id', $event->tenantId)
                    ->where('id', $payload['crm_opportunity_id'])
                    ->update([
                        'erp_sales_order_id' => $event->aggregateId,
                        'erp_sales_order_status' => $payload['status'] ?? str_replace('sales_order.', '', $event->eventType),
                        'status' => in_array($event->eventType, ['sales_order.confirmed', 'sales_order.fulfilled'], true) ? 'won' : 'open',
                        'updated_at' => now(),
                    ]);
            }

            if (Str::startsWith($event->eventType, 'invoice.')) {
                $connection->table('crm_customer_links')->where('erp_customer_id', $customerId)->update(['updated_at' => now()]);
            }
        });
    }

    protected function titleFor(EventEnvelope $event): string
    {
        return ucwords(str_replace(['.', '_'], ' ', $event->eventType));
    }
}
