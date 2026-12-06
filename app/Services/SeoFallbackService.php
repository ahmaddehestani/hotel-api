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
        $title = $this->nonEmpty($seo?->meta_title) ?? $this->nonEmpty($title);
        $description = $this->nonEmpty($seo?->meta_description) ?? $this->nonEmpty($description);
        $image = $seo?->ogImage;
        if ($image && (! $owner instanceof Model || $image->model_type !== $owner->getMorphClass()
            || (string) $image->model_id !== (string) $owner->getKey()
            || ! in_array($image->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true))) $image = null;
        if (! $image && $owner instanceof Model && method_exists($owner, 'featuredImageMedia')) {
            $image = $owner->relationLoaded('featuredImageMedia') ? $owner->getRelation('featuredImageMedia') : $owner->featuredImageMedia()->first();
        }
        if ($image && ! in_array($image->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) $image = null;
        return [
            'meta_title' => $title, 'meta_description' => $description,
            'canonical_url' => $seo?->canonical_url, 'is_indexable' => $seo?->is_indexable ?? true,
            'is_followable' => $seo?->is_followable ?? true, 'og_title' => $this->nonEmpty($seo?->og_title) ?? $title,
            'og_description' => $this->nonEmpty($seo?->og_description) ?? $description, 'og_image' => $image?->getUrl(),
        ];
    }
    private function nonEmpty(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }
}
