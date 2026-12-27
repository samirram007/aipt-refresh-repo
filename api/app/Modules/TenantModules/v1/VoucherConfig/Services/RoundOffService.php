<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use InvalidArgumentException;

/**
 * Deterministic decimal rounding using bcmath. Binary floating point is
 * never used for monetary values.
 */
class RoundOffService
{
    public function round(string $value, int $precision = 2, string $method = 'half_up'): string
    {
        if (! is_numeric($value)) {
            throw new InvalidArgumentException('Round-off value must be numeric.');
        }

        $precision = max(0, min(6, $precision));
        $factor = bcpow('10', (string) $precision);

        $negative = str_starts_with($value, '-');
        $abs = $negative ? substr($value, 1) : $value;
        $scaled = bcmul($abs, $factor, 12);
        $base = bcadd($scaled, '0', 0);
        $remainder = bcsub($scaled, $base, 12);

        switch ($method) {
            case 'half_up':
                if (bccomp($remainder, '0.5', 12) >= 0) {
                    $base = bcadd($base, '1', 0);
                }
                break;

            case 'half_even':
                $compare = bccomp($remainder, '0.5', 12);

                if ($compare > 0 || ($compare === 0 && $this->isOdd($base))) {
                    $base = bcadd($base, '1', 0);
                }
                break;

            case 'ceiling':
                if (! $negative && bccomp($remainder, '0', 12) > 0) {
                    $base = bcadd($base, '1', 0);
                }
                break;

            case 'floor':
                if ($negative && bccomp($remainder, '0', 12) > 0) {
                    $base = bcadd($base, '1', 0);
                }
                break;

            case 'truncate':
                break;

            default:
                throw new InvalidArgumentException("Unsupported rounding method [{$method}].");
        }

        $rounded = bcdiv($base, $factor, $precision);

        return $negative && bccomp($rounded, '0', $precision) !== 0 ? '-'.$rounded : $rounded;
    }

    /**
     * Difference needed to reach the rounded value.
     */
    public function adjustment(string $value, int $precision, string $method): string
    {
        $rounded = $this->round($value, $precision, $method);

        return bcsub($rounded, $value, $precision);
    }

    private function isOdd(string $integer): bool
    {
        return bccomp(bcmod($integer, '2', 0), '0', 0) !== 0;
    }
}
