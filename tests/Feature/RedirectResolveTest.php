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

    public function test_all_owner_histories_resolve_directly_to_latest_slug(): void
    {
        $city = $this->createCity(['slug' => 'redirect-city']);
        $hotel = $this->createHotel($city, ['slug' => 'redirect-hotel', 'is_active' => true, 'is_published' => true]);
        $article = $this->createArticle($this->createArticleCategory(), ['slug' => 'redirect-article']);
        $landingCategory = \App\Models\LandingCategory::query()->create(['name' => 'LC', 'slug' => 'redirect-lc']);
        $landing = \App\Models\Landing::query()->create(['landing_category_id' => $landingCategory->id, 'title' => 'Landing', 'slug' => 'redirect-landing', 'content' => '<p>text</p>', 'is_active' => true, 'published_at' => now()->subMinute()]);
        $category = \App\Models\AttractionCategory::query()->create(['name' => 'AC', 'slug' => 'redirect-ac']);
        $attraction = \App\Models\Attraction::query()->create(['attraction_category_id' => $category->id, 'city_id' => $city->id, 'name' => 'Place', 'slug' => 'redirect-attraction', 'content' => '<p>text</p>', 'is_active' => true, 'published_at' => now()->subMinute()]);
        $owners = ['hotel' => [$hotel, 'hotels'], 'city' => [$city, 'cities'], 'province' => [$city->province, 'provinces'], 'article' => [$article, 'articles'], 'landing' => [$landing, 'landings'], 'attraction' => [$attraction, 'attractions']];
        $service = app(\App\Services\SlugReservationService::class);
        foreach ($owners as $scope => [$owner, $prefix]) {
            $old = $owner->slug;
            $service->update($scope, $owner, ['slug' => $scope.'-middle']);
            $service->update($scope, $owner, ['slug' => $scope.'-final']);
            $this->getJson('/api/v1/seo/resolve?'.http_build_query(['path' => '/'.$prefix.'/'.$old]))->assertOk()
                ->assertJsonPath('data.destination_path', '/'.$prefix.'/'.$scope.'-final')->assertJsonPath('data.status_code', 301);
        }
    }

    public function test_slug_update_rolls_back_when_history_insert_fails(): void
    {
        $this->skipUnlessSqlite();
        $city = $this->createCity(['slug' => 'rollback-original']);
        \Illuminate\Support\Facades\DB::unprepared("CREATE TRIGGER reject_slug BEFORE INSERT ON city_slug_histories BEGIN SELECT RAISE(ABORT, 'forced'); END");
        try {
            app(\App\Services\SlugReservationService::class)->update('city', $city, ['slug' => 'rollback-new']);
            $this->fail('The SQLite trigger should prevent the history insertion.');
        } catch (\Illuminate\Database\QueryException) {
            $this->assertDatabaseHas('cities', ['id' => $city->id, 'slug' => 'rollback-original']);
            $this->assertDatabaseMissing('slug_reservations', ['scope' => 'city', 'slug' => 'rollback-new']);
        }
    }

}
