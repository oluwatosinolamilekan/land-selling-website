<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'land_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
    ];

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }
}
