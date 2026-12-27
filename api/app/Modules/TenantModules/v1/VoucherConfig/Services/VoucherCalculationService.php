<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use InvalidArgumentException;

/**
 * Calculates voucher totals in explicit stages using the published
 * configuration: gross, discount, taxable, tax, charges, total, round-off,
 * payable.
 */
class VoucherCalculationService
{
    public function __construct(
        private TaxCalculationService $tax,
        private RoundOffService $rounding,
    ) {}

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @param  array<int, array<string, mixed>>  $charges
     * @param  array<string, mixed>  $configuration
     * @return array<string, mixed>
     */
    public function calculate(array $lines, array $configuration, array $charges = []): array
    {
        $precision = (int) config('voucher_configuration.currency.precision', 2);
        $taxResult = $this->tax->calculate($lines, (array) ($configuration['tax'] ?? []));

        $chargeTotal = '0';
        $chargeRows = [];

        foreach ($charges as $index => $charge) {
            $amount = (string) ($charge['amount'] ?? '0');

            if (! is_numeric($amount)) {
                throw new InvalidArgumentException("Charge {$index} amount must be numeric.");
            }

            $chargeTotal = bcadd($chargeTotal, $amount, $precision);
            $chargeRows[] = [
                'index' => $index,
                'ledger_id' => $charge['ledger_id'] ?? null,
                'amount' => bcadd('0', $amount, $precision),
            ];
        }

        $total = bcadd(bcadd((string) $taxResult['totals']['taxable'], (string) $taxResult['totals']['tax'], $precision), $chargeTotal, $precision);
        $roundOff = '0';
        $payable = $total;
        $roundOffSettings = (array) ($configuration['round_off'] ?? []);

        if (! empty($roundOffSettings['enabled'])) {
            $target = $this->rounding->round(
                $total,
                (int) ($roundOffSettings['precision'] ?? $precision),
                (string) ($roundOffSettings['method'] ?? 'half_up'),
            );

            $roundOff = bcsub($target, $total, $precision);
            $maxDifference = (string) ($roundOffSettings['max_difference'] ?? '1.00');

            $absoluteRoundOff = str_starts_with($roundOff, '-') ? substr($roundOff, 1) : $roundOff;

            if (bccomp($absoluteRoundOff, $maxDifference, $precision) > 0) {
                throw new InvalidArgumentException('Round-off exceeds the maximum permitted difference.');
            }

            $payable = $target;
        }

        return [
            'stages' => [
                'gross' => bcadd('0', (string) $taxResult['totals']['gross'], $precision),
                'discount' => bcadd('0', (string) $taxResult['totals']['discount'], $precision),
                'taxable' => bcadd('0', (string) $taxResult['totals']['taxable'], $precision),
                'tax' => bcadd('0', (string) $taxResult['totals']['tax'], $precision),
                'charges' => bcadd('0', $chargeTotal, $precision),
                'total' => bcadd('0', $total, $precision),
                'round_off' => bcadd('0', $roundOff, $precision),
                'payable' => bcadd('0', $payable, $precision),
            ],
            'lines' => $taxResult['lines'],
            'taxes' => $taxResult['taxes'],
            'charge_rows' => $chargeRows,
            'round_off' => [
                'amount' => $roundOff,
                'ledger_id' => $roundOffSettings['ledger_id'] ?? null,
            ],
            'currency_precision' => $precision,
        ];
    }
}
