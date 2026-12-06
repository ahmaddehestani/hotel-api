<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminLandingHotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'is_active' => (bool) $this->is_active,
            'is_published' => (bool) $this->is_published,
            'sort_order' => $this->whenPivotLoaded('landing_hotel', fn () => (int) $this->pivot->sort_order),
        ];
    }
}
