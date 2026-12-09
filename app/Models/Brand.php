<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = ['name', 'country'];

    public function gears(): HasMany
    {
        return $this->hasMany(Gear::class);
    }
}