<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $seo = $this->resource->relationLoaded('seoMetadata') ? app(\App\Services\PublicSeoService::class)->entity($this->resource) : null;

        return CityResource::make($this->resource)->toArray($request) + [
            'seo' => $seo,
            'description' => $this->description,
            'faqs' => PublicFaqResource::collection($this->whenLoaded('faqEntries')),
        ];
    }
}
