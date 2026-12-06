<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class RedirectResolveTest extends DomainApiTestCase
{
    public function test_city_changes_resolve_directly_to_final_slug(): void
    {
        $city = $this->createCity(['slug' => 'old-city']);
        $this->signInAsAdmin();
        $this->patchJson('/api/v1/admin/cities/'.$city->id, ['slug' => 'middle-city'])->assertOk();
        $this->patchJson('/api/v1/admin/cities/'.$city->id, ['slug' => 'new-city'])->assertOk();
        $this->getJson('/api/v1/seo/resolve?path=%2Fcities%2Fold-city')->assertOk()
            ->assertJsonPath('data.destination_path', '/cities/new-city')->assertJsonPath('data.status_code', 301);
        $other = $this->createCity();
        $this->patchJson('/api/v1/admin/cities/'.$other->id, ['slug' => 'old-city'])->assertUnprocessable();
    }

    public function test_unknown_and_hidden_paths_are_not_revealed(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city, ['slug' => 'hidden-hotel', 'is_active' => false]);
        $this->getJson('/api/v1/seo/resolve?path=%2Fhotels%2Fhidden-hotel')->assertNotFound();
        $this->getJson('/api/v1/seo/resolve?path=%2Fadmin%2Fsecret')->assertNotFound();
        $this->assertNotNull($hotel->id);
    }
}
