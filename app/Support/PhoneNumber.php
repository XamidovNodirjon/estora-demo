<?php

namespace App\Support;

/**
 * Uzbek phone number helper: "901234567", "998901234567", "+998 (90) 123-45-67"
 * are all turned into one display format "+998 90 123 45 67".
 */
final class PhoneNumber
{
    public const COUNTRY_CODE = '998';

    /**
     * Returns the formatted number or null when the input is not a valid Uzbek number.
     */
    public static function format(?string $raw): ?string
    {
        $digits = self::localDigits($raw);

        if ($digits === null) {
            return null;
        }

        return sprintf(
            '+%s %s %s %s %s',
            self::COUNTRY_CODE,
            substr($digits, 0, 2),
            substr($digits, 2, 3),
            substr($digits, 5, 2),
            substr($digits, 7, 2)
        );
    }

    public static function isValid(?string $raw): bool
    {
        return self::localDigits($raw) !== null;
    }

    /**
     * 9 local digits (operator code + subscriber number) or null.
     */
    private static function localDigits(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);

        if (strlen($digits) === 12 && str_starts_with($digits, self::COUNTRY_CODE)) {
            $digits = substr($digits, 3);
        }

        return strlen($digits) === 9 ? $digits : null;
    }
}
