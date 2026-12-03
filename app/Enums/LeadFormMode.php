<?php

namespace App\Enums;

/**
 * Lead create form tabs: simple (one phone) or bulk (one lead with several phones and required location/category).
 */
enum LeadFormMode: string
{
    case Simple = 'simple';
    case Bulk = 'bulk';

    public function label(): string
    {
        return match ($this) {
            self::Simple => 'Oddiy',
            self::Bulk => 'Ommaviy',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Simple => 'fa-user-plus',
            self::Bulk => 'fa-layer-group',
        };
    }
}
