<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicStoryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'media_type' => $this->media_type->value,
            'link_url' => $this->link_url,
            'duration_seconds' => $this->duration_seconds,
            'media' => MediaResource::make($this->whenLoaded('storyMedia')),
        ];
    }
}
