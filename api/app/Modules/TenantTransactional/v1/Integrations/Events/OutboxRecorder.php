<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Events;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OutboxRecorder
{
    /**
     * Store an event in the transactional outbox. Call inside the same database
     * transaction as the business write.
     */
    public function record(EventEnvelope $event): void
    {
        DB::connection('tenant')->table('integration_outbox')->insert($event->toOutboxRow());
    }

    public function recordRaw(array $event): void
    {
        $envelope = new EventEnvelope(
            eventType: $event['event_type'],
            eventVersion: $event['event_version'] ?? '1.0',
            tenantId: $event['tenant_id'],
            companyId: $event['company_id'] ?? null,
            aggregateType: $event['aggregate_type'],
            aggregateId: (string) $event['aggregate_id'],
            occurredAt: $event['occurred_at'] ?? now()->toIso8601String(),
            correlationId: $event['correlation_id'] ?? null,
            causationId: $event['causation_id'] ?? null,
            payload: $event['payload'] ?? [],
            eventId: $event['event_id'] ?? (string) Str::uuid7(),
        );

        $this->record($envelope);
    }
}
