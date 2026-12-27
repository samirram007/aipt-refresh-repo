<?php

namespace App\Support;

/**
 * Exact decimal helpers. Amounts are converted to integer cents (or thousandths)
 * before arithmetic so financial values never use binary floating point.
 */
class Money
{
    public static function toCents(string|int|float|null $amount): int
    {
        return (int) round(((float) ($amount ?? 0)) * 100);
    }

    public static function fromCents(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    public static function normalize(string|int|float|null $amount): string
    {
        return self::fromCents(self::toCents($amount));
    }

    public static function multiply(string|int|float $price, string|int|float $quantity): string
    {
        $priceCents = self::toCents($price);
        $quantityMilli = (int) round(((float) $quantity) * 1000);

        return self::fromCents((int) round(($priceCents * $quantityMilli) / 1000));
    }

    public static function percentOf(string|int|float $amount, string|int|float $percent): string
    {
        return self::fromCents((int) round(self::toCents($amount) * ((float) $percent) / 100));
    }

    public static function sum(array $amounts): string
    {
        $total = 0;
        foreach ($amounts as $amount) {
            $total += self::toCents($amount);
        }

        return self::fromCents($total);
    }
}
