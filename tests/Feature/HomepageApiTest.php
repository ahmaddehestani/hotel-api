<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class HomepageApiTest extends DomainApiTestCase
{
    public function test_homepage_exposes_all_sections_without_nested_envelopes(): void
    {
        $this->getJson('/api/v1/homepage')->assertOk()->assertJsonStructure([
            'data' => ['banners', 'stories', 'featured_cities', 'featured_hotels', 'latest_articles', 'featured_articles', 'featured_landings', 'faqs', 'seo'],
            'message',
        ])->assertJsonMissingPath('data.banners.data');
    }
    public function test_empty_homepage_collections_and_seo(): void
    {
        $response = $this->getJson('/api/v1/homepage')->assertOk();
        foreach (['banners', 'stories', 'featured_cities', 'featured_hotels', 'latest_articles', 'featured_articles', 'featured_landings', 'faqs'] as $key) {
            $response->assertJsonCount(0, 'data.'.$key);
        }
        $response->assertJsonStructure(['data' => ['seo' => ['canonical_path', 'is_indexable', 'is_followable']]]);
    }

    public function test_featured_hotels_exclude_unpublished_and_have_null_price(): void
    {
        $city = $this->createCity(['is_featured_homepage' => true]);
        $visible = $this->createHotel($city, ['is_hunt' => true, 'is_active' => true, 'is_published' => true]);
        $this->createHotel($city, ['is_hunt' => true, 'is_active' => false]);
        $this->createHotel($city, ['is_hunt' => true, 'is_published' => false]);
        $this->getJson('/api/v1/homepage')->assertOk()
            ->assertJsonPath('data.featured_cities.0.id', $city->id)
            ->assertJsonCount(1, 'data.featured_hotels')
            ->assertJsonPath('data.featured_hotels.0.id', $visible->id)
            ->assertJsonPath('data.featured_hotels.0.display_price', null);
    }
}
