<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Distributes an amount over configured allocation rules. The last target
 * receives the rounding residual so the allocation always reconciles.
 */
class LedgerAllocationService
{
    /**
     * @param  array<int, array<string, mixed>>  $allocations
     * @return array<int, array<string, mixed>>
     */
    public function distribute(string $amount, array $allocations): array
    {
        $precision = (int) config('voucher_configuration.currency.precision', 2);

        if (! is_numeric($amount)) {
            throw new InvalidArgumentException('Allocation source amount must be numeric.');
        }

        $allocations = collect($allocations)
            ->filter(fn ($row) => is_array($row))
            ->sortBy(fn ($row) => (int) ($row['priority'] ?? 0))
            ->values();

        if ($allocations->isEmpty()) {
            return [];
        }

        $results = [];
        $allocated = '0';
        $lastIndex = $allocations->count() - 1;

        foreach ($allocations as $index => $allocation) {
            $method = (string) ($allocation['method'] ?? 'manual');

            $value = match ($method) {
                'fixed_amount' => (string) ($allocation['amount'] ?? '0'),
                'percentage' => bcdiv(bcmul($amount, (string) ($allocation['percentage'] ?? '0'), $precision + 2), '100', $precision + 2),
                'ratio' => bcdiv(
                    bcmul($amount, (string) ($allocation['weight'] ?? '1'), $precision + 2),
                    $this->weightTotal($allocations),
                    $precision + 2,
                ),
                'quantity_based', 'proportional' => bcdiv(
                    bcmul($amount, (string) ($allocation['weight'] ?? '1'), $precision + 2),
                    $this->weightTotal($allocations),
                    $precision + 2,
                ),
                'manual' => (string) ($allocation['amount'] ?? '0'),
                default => throw new InvalidArgumentException("Unsupported allocation method [{$method}]."),
            };

            if ($index === $lastIndex) {
                $value = bcsub($amount, $allocated, $precision);
            }

            $value = bcadd('0', $value, $precision);
            $allocated = bcadd($allocated, $value, $precision);

            $results[] = [
                'allocation_id' => $allocation['id'] ?? null,
                'ledger_id' => $allocation['ledger_id'] ?? null,
                'group_id' => $allocation['group_id'] ?? null,
                'method' => $method,
                'direction' => $allocation['direction'] ?? 'debit',
                'amount' => $value,
                'priority' => (int) ($allocation['priority'] ?? 0),
            ];
        }

        return $results;
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $allocations
     */
    private function weightTotal($allocations): string
    {
        $total = '0';

        foreach ($allocations as $allocation) {
            $total = bcadd($total, (string) ($allocation['weight'] ?? '1'), 6);
        }

        return bccomp($total, '0', 6) === 0 ? '1' : $total;
    }
}
