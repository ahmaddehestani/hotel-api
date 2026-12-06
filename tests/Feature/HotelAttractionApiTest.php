<?php

namespace Tests\Feature;

use App\Models\Attraction;
use App\Models\AttractionCategory;
use App\Models\User;
use Tests\Support\DomainApiTestCase;

class HotelAttractionApiTest extends DomainApiTestCase
{
    private function category(array $attributes = []): AttractionCategory
    {
        static $n = 0;
        $n++;

        return AttractionCategory::query()->create(array_merge([
            'name' => 'Category '.$n,
            'slug' => 'category-'.$n,
            'is_active' => true,
        ], $attributes));
    }

    private function attraction(AttractionCategory $category, array $attributes = []): Attraction
    {
        static $n = 0;
        $n++;

        return Attraction::query()->create(array_merge([
            'attraction_category_id' => $category->id,
            'city_id' => $this->createCity()->id,
            'name' => 'Attraction '.$n,
            'slug' => 'attraction-'.$n,
            'excerpt' => 'Excerpt',
            'content' => '<p>Body</p>',
            'is_active' => true,
            'published_at' => now()->subMinute(),
        ], $attributes));
    }

    public function test_admin_replace_requires_authentication_and_admin_role(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);

        $this->putJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions', ['attractions' => []])->assertUnauthorized();

        $user = User::query()->create(['name' => 'User', 'email' => 'user@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions', ['attractions' => []])
            ->assertForbidden();
    }

    public function test_public_hotel_detail_exposes_nearby_attractions_in_manual_order(): void
    {
        $category = $this->category();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $nearby = $this->attraction($category, ['city_id' => $city->id, 'slug' => 'nearby']);
        $draft = $this->attraction($category, ['city_id' => $city->id, 'slug' => 'draft', 'published_at' => null]);
        $hotel->attractions()->attach($nearby->id, ['distance_meters' => 650, 'sort_order' => 1]);
        $hotel->attractions()->attach($draft->id, ['distance_meters' => 100, 'sort_order' => 0]);

        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonCount(1, 'data.nearby_attractions')
            ->assertJsonPath('data.nearby_attractions.0.id', $nearby->id)
            ->assertJsonPath('data.nearby_attractions.0.distance_meters', 650);

        $hotel->update(['is_published' => false]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertNotFound();
    }
}