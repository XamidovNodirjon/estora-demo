<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Traits\Assignable;
use App\Traits\HasStatusHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use Assignable, HasStatusHistory;

    protected $fillable = [
        'name',
        'phone',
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
    ];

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
