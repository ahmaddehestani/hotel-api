<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AmenityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'image_url' => $this->whenLoaded('imageMedia', fn () => $this->imageMedia?->getUrl(), null),
            'category' => AmenityCategoryResource::make($this->whenLoaded('category')),
        ];
    }
}
