<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name'];

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    public function lands(): HasMany
    {
        return $this->hasMany(Land::class);
    }
}
