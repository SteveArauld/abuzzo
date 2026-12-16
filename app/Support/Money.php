<?php

namespace App\Support;

final class Money
{
    public static function eurosToCents(float $euros): int
    {
        return (int) round($euros * 100);
    }

    public static function format(?int $cents, string $currency = 'EUR'): ?string
    {
        if ($cents === null) {
            return null;
        }

        $amount = number_format($cents / 100, 2, ',', '.');

        return $currency === 'EUR' ? $amount.' €' : $amount.' '.$currency;
    }
}
