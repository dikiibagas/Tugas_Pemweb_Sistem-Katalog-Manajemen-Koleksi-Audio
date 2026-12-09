<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gear extends Model
{
    protected $fillable = ['brand_id', 'model_name', 'category', 'driver_config', 'price_idr'];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}