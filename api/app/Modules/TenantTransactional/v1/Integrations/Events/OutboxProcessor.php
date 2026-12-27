<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Events;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OutboxProcessor
{
    public function __construct(private EventBus $bus) {}

    /**
     * Process pending outbox rows. Retries failures with exponential backoff and
     * moves exhausted rows to dead-letter state.
     *
     * @return array{processed:int, failed:int}
     */
    public function process(int $limit = 100): array
    {
        $connection = DB::connection('tenant');
        $maxAttempts = (int) config('crm_erp.outbox.max_attempts', 5);
        $retryBase = (int) config('crm_erp.outbox.retry_base_seconds', 30);

        $rows = $connection->table('integration_outbox')
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->whereNull('available_at')->orWhere('available_at', '<=', now());
            })
            ->orderBy('occurred_at')
            ->limit($limit)
            ->get();

        $processed = 0;
        $failed = 0;

        foreach ($rows as $row) {
            $event = new EventEnvelope(
                eventType: $row->event_type,
                eventVersion: $row->event_version,
                tenantId: $row->tenant_id,
                companyId: $row->company_id,
                aggregateType: $row->aggregate_type,
                aggregateId: (string) $row->aggregate_id,
                occurredAt: (string) $row->occurred_at,
                correlationId: $row->correlation_id,
                causationId: $row->causation_id,
                payload: json_decode($row->payload, true) ?: [],
                eventId: $row->event_id,
            );

            try {
                $consumers = $this->bus->dispatch($event);

                $connection->transaction(function () use ($connection, $row, $event, $consumers) {
                    $connection->table('integration_outbox')
                        ->where('id', $row->id)
                        ->update([
                            'status' => 'published',
                            'published_at' => now(),
                            'attempts' => $row->attempts + 1,
                            'updated_at' => now(),
                        ]);

                    $connection->table('integration_events')->insertOrIgnore([
                        'id' => (string) Str::uuid7(),
                        'event_id' => $event->eventId,
                        'event_type' => $event->eventType,
                        'event_version' => $event->eventVersion,
                        'tenant_id' => $event->tenantId,
                        'company_id' => $event->companyId,
                        'aggregate_type' => $event->aggregateType,
                        'aggregate_id' => $event->aggregateId,
                        'occurred_at' => $event->occurredAt,
                        'correlation_id' => $event->correlationId,
                        'causation_id' => $event->causationId,
                        'payload' => json_encode($event->payload),
                        'source' => 'erp',
                        'published_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    foreach (array_unique($consumers) as $consumer) {
                        $connection->table('integration_deliveries')->insert([
                            'id' => (string) Str::uuid7(),
                            'outbox_id' => $row->id,
                            'consumer' => $consumer,
                            'status' => 'delivered',
                            'attempts' => 1,
                            'delivered_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                });

                $processed++;
            } catch (\Throwable $e) {
                $attempts = $row->attempts + 1;
                $dead = $attempts >= $maxAttempts;

                $connection->table('integration_outbox')
                    ->where('id', $row->id)
                    ->update([
                        'status' => $dead ? 'dead_letter' : 'pending',
                        'attempts' => $attempts,
                        'last_error' => $e->getMessage(),
                        'available_at' => now()->addSeconds($retryBase * (2 ** ($attempts - 1))),
                        'updated_at' => now(),
                    ]);

                $connection->table('integration_failures')->insert([
                    'id' => (string) Str::uuid7(),
                    'outbox_id' => $row->id,
                    'event_id' => $row->event_id,
                    'consumer' => 'event-bus',
                    'error' => $e->getMessage(),
                    'payload' => $row->payload,
                    'failed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                Log::warning('Integration outbox processing failed', [
                    'event_id' => $row->event_id,
                    'attempts' => $attempts,
                    'dead_letter' => $dead,
                    'error' => $e->getMessage(),
                ]);

                $failed++;
            }
        }

        return ['processed' => $processed, 'failed' => $failed];
    }
}
