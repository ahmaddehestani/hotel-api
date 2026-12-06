<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminStoryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'story_group_id' => $this->story_group_id, 'media_type' => $this->media_type->value,
            'link_url' => $this->link_url, 'sort_order' => $this->sort_order, 'duration_seconds' => $this->duration_seconds,
            'media' => MediaResource::make($this->whenLoaded('storyMedia')),
            'created_at' => $this->created_at?->toIso8601String(), 'updated_at' => $this->updated_at?->toIso8601String()];
    }
}
