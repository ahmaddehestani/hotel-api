<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminArticleReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'article_id' => $this->article_id,
            'article' => $this->whenLoaded('article', fn () => ['id' => $this->article->id, 'title' => $this->article->title, 'slug' => $this->article->slug]),
            'author_name' => $this->author_name, 'mobile' => $this->mobile, 'email' => $this->email,
            'rating' => $this->rating, 'body' => $this->body,
            'status' => $this->status instanceof \App\Enums\ReviewStatus ? $this->status->value : $this->status,
            'manager_reply' => $this->manager_reply, 'manager_replied_at' => $this->manager_replied_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String()];
    }
}
