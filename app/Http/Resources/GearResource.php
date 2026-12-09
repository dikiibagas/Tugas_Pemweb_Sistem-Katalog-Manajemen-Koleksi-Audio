<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GearResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'model_name' => $this->model_name,
            'category' => $this->category,
            'driver_config' => $this->driver_config,
            'price_idr' => $this->price_idr,
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}