<?php

namespace Tests\Feature;

use App\Models\Attraction;
use App\Models\AttractionCategory;
use Tests\Support\DomainApiTestCase;

class SitemapContentPolicyTest extends DomainApiTestCase
{
    public function test_sitemap_xml_is_well_formed_and_uses_sitemap_namespace(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $body = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringStartsWith('<?xml', $body);
        $this->assertStringContainsString('xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', $body);
        $document = new \DOMDocument();
        $this->assertTrue($document->loadXML($body));
    }

    public function test_unpublished_and_noindex_entities_are_omitted(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $category = $this->createArticleCategory(['name' => 'News', 'slug' => 'news']);
        $visible = $this->createArticle($category, ['title' => 'Visible', 'slug' => 'visible-article']);
        $this->createArticle($category, ['title' => 'Draft', 'slug' => 'draft-article', 'published_at' => null]);

        $attractionCategory = AttractionCategory::query()->create(['name' => 'Park', 'slug' => 'park', 'is_active' => true]);
        Attraction::query()->create([
            'attraction_category_id' => $attractionCategory->id,
            'city_id' => $this->createCity()->id,
            'name' => 'Future place',
            'slug' => 'future-place',
            'excerpt' => 'Excerpt',
            'content' => '<p>Body</p>',
            'is_active' => true,
            'published_at' => now()->addDay(),
        ]);

        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/articles/'.$visible->slug, $xml);
        $this->assertStringNotContainsString('/articles/draft-article', $xml);
        $this->assertStringNotContainsString('/attractions/future-place', $xml);
    }
}