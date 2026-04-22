<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class LandImage extends Model
{
    protected $fillable = ['land_id', 'image_path'];

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }
}
