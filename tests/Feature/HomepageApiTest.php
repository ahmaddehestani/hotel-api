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
}
