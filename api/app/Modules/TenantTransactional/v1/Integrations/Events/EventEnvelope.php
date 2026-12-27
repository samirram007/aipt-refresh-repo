<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Events;

use Illuminate\Support\Str;

class EventEnvelope
{
    public function __construct(
        public string $eventType,
        public string $eventVersion,
        public string $tenantId,
        public ?string $companyId,
        public string $aggregateType,
        public string $aggregateId,
        public string $occurredAt,
        public ?string $correlationId,
        public ?string $causationId,
        public array $payload,
        public ?string $eventId = null,
    ) {
        $this->eventId ??= (string) Str::uuid7();
    }

    public static function make(
        string $eventType,
        string $tenantId,
        ?string $companyId,
        string $aggregateType,
        string $aggregateId,
        array $payload,
        ?string $correlationId = null,
        ?string $causationId = null,
        string $version = '1.0',
    ): self {
        return new self(
            $eventType,
            $version,
            $tenantId,
            $companyId,
            $aggregateType,
            $aggregateId,
            now()->toIso8601String(),
            $correlationId ?? (string) Str::uuid7(),
            $causationId,
            $payload,
        );
    }

    public function toOutboxRow(): array
    {
        return [
            'id' => (string) Str::uuid7(),
            'event_id' => $this->eventId,
            'event_type' => $this->eventType,
            'event_version' => $this->eventVersion,
            'tenant_id' => $this->tenantId,
            'company_id' => $this->companyId,
            'aggregate_type' => $this->aggregateType,
            'aggregate_id' => $this->aggregateId,
            'occurred_at' => $this->occurredAt,
            'correlation_id' => $this->correlationId,
            'causation_id' => $this->causationId,
            'payload' => json_encode($this->payload),
            'status' => 'pending',
            'attempts' => 0,
            'available_at' => now(),
        ];
    }

    public function toArray(): array
    {
        return [
            'event_id' => $this->eventId,
            'event_type' => $this->eventType,
            'event_version' => $this->eventVersion,
            'tenant_id' => $this->tenantId,
            'company_id' => $this->companyId,
            'aggregate_type' => $this->aggregateType,
            'aggregate_id' => $this->aggregateId,
            'occurred_at' => $this->occurredAt,
            'correlation_id' => $this->correlationId,
            'causation_id' => $this->causationId,
            'payload' => $this->payload,
        ];
    }
}
