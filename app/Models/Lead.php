<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Traits\Assignable;
use App\Traits\HasStatusHistory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use Assignable, HasStatusHistory;

    /**
     * Max numbers one lead can have (main phone + extra phones).
     */
    public const MAX_PHONES = 5;

    protected $fillable = [
        'name',
        'phone',
        'extra_phones',
        'description',
        'region_id',
        'city_id',
        'category_id',
        'status',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected $casts = [
        'status' => LeadStatus::class,
        'extra_phones' => 'array',
    ];

    /**
     * All numbers of the lead, main phone first.
     */
    protected function phones(): Attribute
    {
        return Attribute::get(fn () => array_values(array_filter([$this->phone, ...($this->extra_phones ?? [])])));
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
