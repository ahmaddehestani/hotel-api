<?php

namespace App\Services;

use App\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Model;

class SeoFallbackService
{
    public function resolve(Model|string $owner, ?SeoMetadata $seo): array
    {
        $title = $owner instanceof Model ? ($owner->title ?? $owner->name ?? null) : null;
        $description = $owner instanceof Model ? ($owner->excerpt ?? $owner->short_description ?? $owner->description ?? null) : null;
        $description = $description === null ? null : trim(strip_tags((string) $description));
        $title = $seo?->meta_title ?: $title;
        $description = $seo?->meta_description ?: ($description ?: null);
        $image = $seo?->ogImage;
        if (! $image && $owner instanceof Model && method_exists($owner, 'featuredImageMedia')) {
            $image = $owner->featuredImageMedia()->first();
        }
        return [
            'meta_title' => $title, 'meta_description' => $description,
            'canonical_url' => $seo?->canonical_url, 'is_indexable' => $seo?->is_indexable ?? true,
            'is_followable' => $seo?->is_followable ?? true, 'og_title' => $seo?->og_title ?: $title,
            'og_description' => $seo?->og_description ?: $description, 'og_image' => $image?->getUrl(),
        ];
    }
}
