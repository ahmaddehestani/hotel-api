<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class PublicSeoService
{
    private const PREFIXES = ['hotel' => '/hotels/', 'article' => '/articles/', 'landing' => '/landings/', 'attraction' => '/attractions/', 'city' => '/cities/', 'province' => '/provinces/'];
    private const PAGES = ['homepage' => '/', 'contact' => '/contact', 'hotels_index' => '/hotels', 'articles_index' => '/articles', 'landings_index' => '/landings', 'attractions_index' => '/attractions'];

    public function entity(Model $owner): array
    {
        $type = $owner->seoOwnerType();
        $metadata = $owner->relationLoaded('seoMetadata') ? $owner->getRelation('seoMetadata') : null;
        $seo = app(SeoFallbackService::class)->resolve($owner, $metadata);
        $path = self::PREFIXES[$type].rawurlencode((string) $owner->slug);
        return $this->canonical($seo, $path);
    }

    public function staticPage(string $key): array
    {
        abort_unless(isset(self::PAGES[$key]), 404);
        $result = app(SeoMetadataService::class)->read('static_page', $key);
        return $this->canonical($result['resolved'], self::PAGES[$key]);
    }

    public function schema(Model $owner, array $seo): ?array
    {
        $type = $owner->seoOwnerType();
        $schemaType = ['hotel' => 'Hotel', 'article' => 'Article', 'attraction' => 'TouristAttraction'][$type] ?? null;
        if (! $schemaType) return null;
        $data = ['@context' => 'https://schema.org', '@type' => $schemaType, 'name' => $owner->title ?? $owner->name];
        if ($seo['canonical_url']) $data['url'] = $seo['canonical_url'];
        if ($seo['meta_description']) $data['description'] = $seo['meta_description'];
        if ($seo['og_image']) $data['image'] = $seo['og_image'];
        if ($type === 'article' && $owner->published_at) $data['datePublished'] = $owner->published_at->toIso8601String();
        if ($type === 'article' && $owner->relationLoaded('author') && $owner->author && $owner->author->name) {
            $data['author'] = ['@type' => 'Person', 'name' => $owner->author->name];
        }
        if (in_array($type, ['hotel', 'article'], true) && (int) ($owner->approved_reviews_count ?? 0) > 0 && $owner->approved_reviews_avg_rating !== null) {
            $data['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => round((float) $owner->approved_reviews_avg_rating, 2), 'reviewCount' => (int) $owner->approved_reviews_count];
        }
        return $data;
    }

    public function breadcrumbs(Model $owner, array $seo): ?array
    {
        $base = config('seo.frontend_url');
        if (! $this->safeUrl($base, true) || ! $owner->relationLoaded('city') || ! $owner->city) return null;
        $city = $owner->city;
        if (! $city->name || ! $city->slug || ! $owner->slug) return null;
        $items = [];
        if ($city->relationLoaded('province') && $city->province && $city->province->name && $city->province->slug) {
            $items[] = ['name' => $city->province->name, 'item' => rtrim($base, '/').'/provinces/'.rawurlencode((string) $city->province->slug)];
        }
        $items[] = ['name' => $city->name, 'item' => rtrim($base, '/').'/cities/'.rawurlencode((string) $city->slug)];
        $items[] = ['name' => $owner->name ?? $owner->title, 'item' => rtrim($base, '/').$seo['canonical_path']];
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map(
            static fn ($index, $item) => ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $item['name'], 'item' => $item['item']],
            array_keys($items), $items
        )];
    }

    private function canonical(array $seo, string $path): array
    {
        $url = $seo['canonical_url'];
        if (! $this->safeUrl($url)) $url = null;
        $base = config('seo.frontend_url');
        if (! $url && $this->safeUrl($base, true)) $url = rtrim($base, '/').$path;
        $seo['canonical_url'] = $url;
        $seo['canonical_path'] = $path;
        return $seo;
    }

    private function safeUrl(mixed $url, bool $base = false): bool
    {
        if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) return false;
        $parts = parse_url($url);
        return is_array($parts) && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && ! empty($parts['host']) && ! isset($parts['user']) && ! isset($parts['pass']) && ! isset($parts['fragment'])
            && (! $base || (empty($parts['query']) && in_array($parts['path'] ?? '', ['', '/'], true)));
    }
}
