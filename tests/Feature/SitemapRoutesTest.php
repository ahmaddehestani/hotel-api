<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class SitemapRoutesTest extends DomainApiTestCase
{
    public function test_public_sitemap_and_robots_use_frontend_origin(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('https://frontend.example.test/', false);
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Sitemap: https://frontend.example.test/sitemap.xml', false);
    }

    public function test_missing_domain_returns_service_unavailable(): void
    {
        config(['seo.frontend_url' => null]);
        $this->get('/sitemap.xml')->assertStatus(503);
        $this->get('/robots.txt')->assertStatus(503);
    }

    public function test_only_public_hotels_are_included_and_slug_changes_are_immediate(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $city = $this->createCity();
        $hotel = $this->createHotel($city, ['slug' => 'visible-hotel']);
        $this->createHotel($city, ['slug' => 'inactive-hotel', 'is_active' => false]);
        $this->createHotel($city, ['slug' => 'draft-hotel', 'is_published' => false]);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/hotels/visible-hotel', false)
            ->assertDontSee('/hotels/inactive-hotel', false)->assertDontSee('/hotels/draft-hotel', false);
        $hotel->update(['slug' => 'renamed-hotel']);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/hotels/renamed-hotel', false)
            ->assertDontSee('/hotels/visible-hotel', false);
    }
}
