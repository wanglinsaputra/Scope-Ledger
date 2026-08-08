<?php

namespace App\Support;

use NumberFormatter;

class Currency
{
    public static function format(float|int|string $amount, string $currency, string $locale = 'en'): string
    {
        if (! class_exists(NumberFormatter::class)) {
            // Intl missing: fall back to plain thousands separator.
            return number_format((float) $amount, 2);
        }

        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, self::decimals($currency));
        $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, self::decimals($currency));

        return $formatter->formatCurrency((float) $amount, $currency);
    }

    public static function decimals(string $currency): int
    {
        return config("currencies.{$currency}", 2);
    }

    public static function detectFromLocale(?string $locale): string
    {
        $map = [
            'id' => 'IDR', 'ms' => 'MYR', 'sg' => 'SGD', 'th' => 'THB',
            'vi' => 'VND', 'ph' => 'PHP', 'in' => 'INR', 'jp' => 'JPY',
            'cn' => 'CNY', 'kr' => 'KRW', 'us' => 'USD', 'gb' => 'GBP',
            'eu' => 'EUR', 'de' => 'EUR', 'fr' => 'EUR', 'nl' => 'EUR',
            'it' => 'EUR', 'es' => 'EUR', 'pt' => 'EUR', 'sa' => 'SAR',
            'ae' => 'AED', 'au' => 'AUD', 'nz' => 'NZD', 'ca' => 'CAD',
            'ch' => 'CHF', 'bh' => 'BHD', 'kw' => 'KWD', 'om' => 'OMR',
            'jo' => 'JOD', 'tr' => 'TRY', 'ru' => 'RUB', 'br' => 'BRL',
            'mx' => 'MXN', 'za' => 'ZAR', 'eg' => 'EGP', 'il' => 'ILS',
        ];

        if (! $locale) {
            return 'USD';
        }

        $country = strtolower(explode('-', $locale)[0] ?? $locale);
        $region = strtolower(explode('-', $locale)[1] ?? '');

        return $map[$region ?: $country] ?? $map[$country] ?? 'USD';
    }
}