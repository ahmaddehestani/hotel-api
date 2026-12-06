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
    public function test_a_to_b_to_a_resolves_current_and_previous_without_loop(): void
    {
        $city = $this->createCity(['slug' => 'first']); $this->signInAsAdmin();
        $this->patchJson('/api/v1/admin/cities/'.$city->id, ['slug' => 'second'])->assertOk();
        $this->patchJson('/api/v1/admin/cities/'.$city->id, ['slug' => 'first'])->assertOk();
        $this->getJson('/api/v1/seo/resolve?path=%2Fcities%2Ffirst')->assertOk()->assertJsonPath('data.type', 'current');
        $this->getJson('/api/v1/seo/resolve?path=%2Fcities%2Fsecond')->assertOk()->assertJsonPath('data.destination_path', '/cities/first')->assertJsonPath('data.status_code', 301);
    }

    public function test_slug_reservation_is_scoped_and_rejects_another_owner(): void
    {
        $first = $this->createCity(['slug' => 'place-a']); $second = $this->createCity(['slug' => 'place-b']);
        $this->signInAsAdmin();
        $this->patchJson('/api/v1/admin/cities/'.$first->id, ['slug' => 'place-c'])->assertOk();
        $this->patchJson('/api/v1/admin/cities/'.$second->id, ['slug' => 'place-a'])->assertUnprocessable();
        $this->assertDatabaseHas('cities', ['id' => $second->id, 'slug' => 'place-b']);
    }

}
