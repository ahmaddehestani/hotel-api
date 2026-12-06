<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = ['id' => $this->id, 'article_category_id' => $this->article_category_id, 'author_id' => $this->author_id,
            'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt, 'content' => $this->content,
            'is_active' => (bool) $this->is_active, 'published_at' => $this->published_at?->toIso8601String(),
            'is_featured_homepage' => (bool) $this->is_featured_homepage, 'homepage_sort_order' => $this->homepage_sort_order,
            'category' => ArticleCategoryResource::make($this->whenLoaded('category')),
            'author' => ArticleAuthorResource::make($this->whenLoaded('author')),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'content_media' => MediaResource::collection($this->whenLoaded('contentMedia')),
            'hotels' => AdminLandingHotelResource::collection($this->whenLoaded('hotels')),
            'landings' => ArticleLandingResource::collection($this->whenLoaded('landings')),
            'created_at' => $this->created_at?->toIso8601String(), 'updated_at' => $this->updated_at?->toIso8601String()];
        if ($this->resource->relationLoaded('faqBankItems') && $this->resource->relationLoaded('customFaqItems')) {
            $data['faqs'] = ['bank_items' => FaqBankItemResource::collection($this->resource->getRelation('faqBankItems')),
                'custom_items' => CustomFaqResource::collection($this->resource->getRelation('customFaqItems'))];
        }
        if ($this->resource->relationLoaded('slugHistory')) {
            $data['previous_slugs'] = $this->resource->getRelation('slugHistory')->pluck('slug')->values();
        }
        return $data;
    }
}
