<?php

namespace App\Enums;

/**
 * How a lead is created: quick form or detailed form with location and category.
 */
enum LeadFormMode: string
{
    case Simple = 'simple';
    case Detailed = 'detailed';

    public function label(): string
    {
        return match ($this) {
            self::Simple => 'Oddiy',
            self::Detailed => 'Batafsil',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Simple => 'fa-bolt',
            self::Detailed => 'fa-map-location-dot',
        };
    }

    /**
     * Whether region, city and category are mandatory in this mode.
     */
    public function requiresDetails(): bool
    {
        return $this === self::Detailed;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
