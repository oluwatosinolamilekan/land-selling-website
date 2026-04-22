<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    protected $fillable = [
        'state_id',
        'district_id',
        'title',
        'price_total',
        'price_per_unit',
        'price_type',
        'land_size',
        'area_address',
        'map_link',
        'latitude',
        'longitude',
        'description',
        'status',
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(LandImage::class);
    }
}
