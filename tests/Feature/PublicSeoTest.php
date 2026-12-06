<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class PublicSeoTest extends DomainApiTestCase
{
    public function test_city_detail_uses_real_name_and_canonical_path_without_backend_domain(): void
    {
        config(['seo.frontend_url' => null]);
        $city = $this->createCity(['name' => 'Real City', 'slug' => 'real-city']);
        $this->getJson('/api/v1/cities/real-city')->assertOk()
            ->assertJsonPath('data.seo.meta_title', 'Real City')
            ->assertJsonPath('data.seo.canonical_url', null)
            ->assertJsonPath('data.seo.canonical_path', '/cities/real-city');
    }

    public function test_static_page_overrides_are_public_and_follow_flags_are_independent(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $this->signInAsAdmin();
        $this->putJson('/api/v1/admin/seo/static_page/homepage', ['meta_title' => 'Home', 'is_indexable' => false, 'is_followable' => true])->assertOk();
        $this->getJson('/api/v1/seo/static-pages/homepage')->assertOk()
            ->assertJsonPath('data.canonical_path', '/')->assertJsonPath('data.canonical_url', 'https://frontend.example.test/')
            ->assertJsonPath('data.is_indexable', false)->assertJsonPath('data.is_followable', true);
        $this->getJson('/api/v1/seo/static-pages/unknown')->assertNotFound();
    }

    public function test_hidden_hotel_is_not_exposed_and_no_fake_rating_is_created(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city, ['slug' => 'test-hotel-seo', 'is_active' => true, 'is_published' => true]);
        $response = $this->getJson('/api/v1/hotels/test-hotel-seo')->assertOk()
            ->assertJsonPath('data.seo.canonical_path', '/hotels/test-hotel-seo')
            ->assertJsonPath('data.structured_data.@type', 'Hotel');
        $this->assertArrayNotHasKey('aggregateRating', $response->json('data.structured_data'));
        $hotel->update(['is_active' => false]);
        $this->getJson('/api/v1/hotels/test-hotel-seo')->assertNotFound();
    }
}
