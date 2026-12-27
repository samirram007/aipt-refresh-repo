<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Events;

use Illuminate\Support\Str;

/**
 * In-process event bus. It can later be replaced by Redis Streams/RabbitMQ
 * without changing the outbox or consumer contracts.
 */
class EventBus
{
    /** @var array<string, array<int, callable>> */
    protected array $listeners = [];

    public function listen(string $eventTypePattern, callable $listener): void
    {
        $this->listeners[$eventTypePattern][] = $listener;
    }

    /**
     * @return array<int, string> consumer names
     */
    public function dispatch(EventEnvelope $event): array
    {
        $consumedBy = [];

        foreach ($this->listeners as $pattern => $listeners) {
            if (! Str::is($pattern, $event->eventType)) {
                continue;
            }

            foreach ($listeners as $listener) {
                $consumerName = $this->consumerName($listener);
                $listener($event);
                $consumedBy[] = $consumerName;
            }
        }

        return $consumedBy;
    }

    protected function consumerName(callable $listener): string
    {
        if (is_array($listener)) {
            return is_object($listener[0]) ? get_class($listener[0]) : (string) $listener[0];
        }

        if (is_string($listener)) {
            return $listener;
        }

        if ($listener instanceof \Closure) {
            return 'closure-'.spl_object_id($listener);
        }

        return 'listener';
    }
}
