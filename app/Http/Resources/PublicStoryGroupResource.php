<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicStoryGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'cover' => MediaResource::make($this->whenLoaded('coverMedia')),
            'items' => PublicStoryItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
