<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'country' => $this->country,
            'gears' => GearResource::collection($this->whenLoaded('gears')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
