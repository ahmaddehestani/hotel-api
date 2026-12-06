<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Attraction;
use App\Models\City;
use App\Models\Hotel;
use App\Models\Landing;
use App\Models\Province;
use Generator;
use RuntimeException;

class SitemapEntrySource
{
    /** @return Generator<array{loc:string,lastmod:?string}> */
    public function entries(): Generator
    {
        $origin = app(SitemapFrontendOrigin::class)->resolve();
        if ($origin === null) throw new RuntimeException('Frontend origin is not configured.');
        $seo = app(PublicSeoService::class);
        foreach (['homepage', 'contact', 'hotels_index', 'articles_index', 'landings_index', 'attractions_index'] as $key) {
            $resolved = $seo->staticPage($key);
            $expected = $origin.$resolved['canonical_path'];
            if ($resolved['is_indexable'] && $resolved['canonical_url'] === $expected) {
                yield ['loc' => $expected, 'lastmod' => null];
            }
        }
        $queries = [
            Province::query(), City::query(),
            Hotel::query()->where('is_active', true)->where('is_published', true),
            Article::query()->publiclyAvailable(), Landing::query()->publiclyAvailable(), Attraction::query()->publiclyAvailable(),
        ];
        foreach ($queries as $query) {
            foreach ($query->with(['seoMetadata.ogImage', 'featuredImageMedia'])->lazyById(200) as $entity) {
                $resolved = $seo->entity($entity);
                $expected = $origin.$resolved['canonical_path'];
                // Overrides outside the canonical path are omitted, avoiding duplicates
                // and foreign origins without storing every URL in memory.
                if (! $resolved['is_indexable'] || $resolved['canonical_url'] !== $expected) continue;
                $updated = $entity->updated_at;
                $seoUpdated = $entity->seoMetadata?->updated_at;
                if ($seoUpdated && (! $updated || $seoUpdated->gt($updated))) $updated = $seoUpdated;
                yield ['loc' => $expected, 'lastmod' => $updated?->toAtomString()];
            }
        }
    }
}
