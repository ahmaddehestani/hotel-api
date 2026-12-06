<?php

namespace App\Http\Resources;

use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomDailyPriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $pricing = app(PricingService::class);
        return ['id' => $this->id, 'date' => $this->date->format('Y-m-d'), 'original_price' => $this->original_price,
            'final_price' => $this->final_price, 'discount_percent' => $pricing->discountPercent((int) $this->original_price, (int) $this->final_price),
            'extra_person_price' => $this->extra_person_price,
            'child_prices' => $this->whenLoaded('childPrices', fn () => $this->childPrices->map(fn ($child) => [
                'age_range_id' => $child->age_range_id, 'min_age' => $child->min_age, 'max_age' => $child->max_age, 'price' => $child->price,
            ])->values())];
    }
}
