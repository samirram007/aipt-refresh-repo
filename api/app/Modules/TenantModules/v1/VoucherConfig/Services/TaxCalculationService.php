<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use InvalidArgumentException;

/**
 * Tax calculation for voucher lines. Rates and components come from published
 * configuration. Details are returned so they can be stored for audit.
 */
class TaxCalculationService
{
    public function __construct(private RoundOffService $rounding) {}

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @param  array<string, mixed>  $tax
     * @return array<string, mixed>
     */
    public function calculate(array $lines, array $tax): array
    {
        $scale = (int) config('voucher_configuration.currency.amount_scale', 6);
        $moneyPrecision = (int) config('voucher_configuration.currency.precision', 2);
        $taxPrecision = (int) config('voucher_configuration.currency.tax_precision', 2);
        $mode = (string) ($tax['mode'] ?? 'exclusive');
        $components = array_values((array) ($tax['components'] ?? []));
        $totalRate = '0';

        foreach ($components as $component) {
            if (! is_numeric($component['rate'] ?? null)) {
                throw new InvalidArgumentException('Tax component rate must be numeric.');
            }

            $totalRate = bcadd($totalRate, (string) $component['rate'], $scale);
        }

        $result = [];
        $totals = ['gross' => '0', 'discount' => '0', 'taxable' => '0', 'tax' => '0', 'total' => '0'];
        $taxTotals = [];

        foreach ($components as $component) {
            $taxTotals[(string) $component['code']] = '0';
        }

        foreach ($lines as $index => $line) {
            $quantity = (string) ($line['quantity'] ?? '1');
            $rate = (string) ($line['rate'] ?? '0');
            $gross = bcmul($quantity, $rate, $scale);

            $discount = '0';

            if (isset($line['discount']) && is_numeric($line['discount']) && bccomp((string) $line['discount'], '0', $scale) !== 0) {
                $discount = bcadd('0', (string) $line['discount'], $scale);
            } elseif (isset($line['discount_percent']) && is_numeric($line['discount_percent'])) {
                $discount = bcdiv(bcmul($gross, (string) $line['discount_percent'], $scale), '100', $scale);
            }

            if (bccomp($discount, $gross, $scale) > 0) {
                $discount = $gross;
            }

            $net = bcsub($gross, $discount, $scale);
            $exempt = (bool) ($line['tax_exempt'] ?? false);
            $lineTaxes = [];

            foreach ($components as $component) {
                $lineTaxes[(string) $component['code']] = '0';
            }

            if ($exempt || $mode === 'none' || bccomp($totalRate, '0', $scale) === 0) {
                $taxable = $net;
                $total = $net;

                if ($mode === 'inclusive' && ! $exempt && bccomp($totalRate, '0', $scale) !== 0) {
                    $taxable = bcdiv($net, bcadd('1', bcdiv($totalRate, '100', $scale), $scale), $scale);
                    $total = $net;
                }
            } elseif ($mode === 'inclusive') {
                $taxable = bcdiv($net, bcadd('1', bcdiv($totalRate, '100', $scale), $scale), $scale);
                $total = $net;

                foreach ($components as $component) {
                    $amount = bcdiv(bcmul($taxable, (string) $component['rate'], $scale), '100', $scale);
                    $amount = $this->rounding->round($amount, $taxPrecision, 'half_up');
                    $lineTaxes[(string) $component['code']] = $amount;
                }
            } else {
                $taxable = $net;
                $taxSum = '0';

                foreach ($components as $component) {
                    $amount = bcdiv(bcmul($taxable, (string) $component['rate'], $scale), '100', $scale);
                    $amount = $this->rounding->round($amount, $taxPrecision, 'half_up');
                    $lineTaxes[(string) $component['code']] = $amount;
                    $taxSum = bcadd($taxSum, $amount, $taxPrecision);
                }

                $total = bcadd($taxable, $taxSum, $scale);
            }

            $lineTaxTotal = '0';

            foreach ($lineTaxes as $code => $amount) {
                $taxTotals[$code] = bcadd($taxTotals[$code], $amount, $taxPrecision);
                $lineTaxTotal = bcadd($lineTaxTotal, $amount, $taxPrecision);
            }

            $result[] = [
                'index' => $index,
                'quantity' => $quantity,
                'rate' => $rate,
                'gross' => bcadd('0', $gross, $moneyPrecision),
                'discount' => bcadd('0', $discount, $moneyPrecision),
                'taxable' => bcadd('0', $taxable, $moneyPrecision),
                'taxes' => $lineTaxes,
                'tax' => bcadd('0', $lineTaxTotal, $moneyPrecision),
                'total' => bcadd('0', $total, $moneyPrecision),
                'tax_exempt' => $exempt,
            ];

            $totals['gross'] = bcadd($totals['gross'], $gross, $moneyPrecision);
            $totals['discount'] = bcadd($totals['discount'], $discount, $moneyPrecision);
            $totals['taxable'] = bcadd($totals['taxable'], $taxable, $moneyPrecision);
            $totals['tax'] = bcadd($totals['tax'], $lineTaxTotal, $moneyPrecision);
            $totals['total'] = bcadd($totals['total'], $total, $moneyPrecision);
        }

        return [
            'mode' => $mode,
            'lines' => $result,
            'taxes' => $taxTotals,
            'totals' => $totals,
        ];
    }
}
