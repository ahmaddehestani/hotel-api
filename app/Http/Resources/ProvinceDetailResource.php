<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProvinceDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ProvinceResource::make($this->resource)->toArray($request) + [
            'description' => $this->description,
            'faqs' => PublicFaqResource::collection($this->whenLoaded('faqEntries')),
        ];
    }
}
