<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelChildAgeRangeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'hotel_id' => $this->hotel_id, 'min_age' => $this->min_age, 'max_age' => $this->max_age];
    }
}
