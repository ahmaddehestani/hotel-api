<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt,
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'author' => ArticleAuthorResource::make($this->whenLoaded('author')),
            'category' => ArticleCategoryResource::make($this->whenLoaded('category')),
            'average_rating' => $this->ratingAverage(), 'review_count' => (int) ($this->approved_reviews_count ?? 0),
            'published_at' => $this->published_at?->toIso8601String()];
    }

    private function ratingAverage(): ?float
    {
        $average = $this->approved_reviews_avg_rating;
        return $average === null ? null : round((float) $average, 2);
    }
}
