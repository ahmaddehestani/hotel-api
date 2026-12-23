<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;
use App\Models\HotelType;
use Illuminate\Support\Facades\DB;

class HotelApiTest extends DomainApiTestCase
{
    public function test_admin_can_create_and_update_hotel_status_and_reject_a_street_from_another_city(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Isfahan', 'slug' => 'isfahan']);
        $otherCity = $this->createCity(['name' => 'Qom', 'slug' => 'qom']);
        $foreignStreet = $this->createStreet($otherCity, ['name' => 'Foreign Street']);

        $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(),
            'street_id' => $foreignStreet->getKey(),
            'name' => 'Invalid Hotel',
            'slug' => 'invalid-hotel',
        ])->assertUnprocessable()->assertJsonValidationErrors('street_id');

        $created = $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(),
            'hotel_type_id' => HotelType::query()->firstOrCreate(['slug' => 'hotel-type-test'], ['name' => 'Hotel Type Test'])->getKey(),
            'name' => 'Isfahan Hotel',
            'slug' => 'isfahan-hotel',
            'description' => 'A public description',
            'is_hunt' => true,
            'is_active' => false,
            'is_published' => true,
        ])->assertCreated()
            ->assertJsonPath('data.is_hunt', true)
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.is_published', true);

        $hotelId = $created->json('data.id');

        $this->patchJson('/api/v1/admin/hotels/'.$hotelId, [
            'is_active' => true,
            'is_published' => true,
        ])->assertOk()
            ->assertJsonPath('data.is_active', true)
            ->assertJsonPath('data.is_published', true);
    }

    public function test_public_hotel_list_filters_publication_search_city_and_hunt_and_paginates(): void
    {
        $city = $this->createCity(['name' => 'Mashhad', 'slug' => 'mashhad']);
        $otherCity = $this->createCity(['name' => 'Yazd', 'slug' => 'yazd']);
        $firstHotel = $this->createHotel($city, [
            'name' => 'Alpine Garden Hotel',
            'slug' => 'alpine-garden',
            'description' => 'Contains the secret phrase',
        ]);
        $huntHotel = $this->createHotel($city, [
            'name' => 'Alpine Hunt Lodge',
            'slug' => 'alpine-hunt',
            'is_hunt' => true,
        ]);
        $this->createHotel($city, [
            'name' => 'Hidden Inactive Hotel',
            'slug' => 'hidden-inactive',
            'is_active' => false,
        ]);
        $this->createHotel($city, [
            'name' => 'Hidden Draft Hotel',
            'slug' => 'hidden-draft',
            'is_published' => false,
        ]);
        $this->createHotel($otherCity, [
            'name' => 'Alpine Other City Hotel',
            'slug' => 'alpine-other-city',
        ]);

        $page = $this->getJson('/api/v1/hotels?q=Alpine&city_id='.$city->getKey().'&per_page=1');

        $page->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $huntHotel->getKey())
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonMissingPath('data.0.is_active')
            ->assertJsonMissingPath('data.0.is_published')
            ->assertJsonPath('data.0.is_hunt', true)
            ->assertJsonMissingPath('data.0.description');

        $huntFilter = $this->getJson('/api/v1/hotels?q=Alpine&city_id='.$city->getKey().'&is_hunt=1');
        $huntFilter->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $huntHotel->getKey());

        $descriptionSearch = $this->getJson('/api/v1/hotels?q=secret phrase');
        $descriptionSearch->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $firstHotel->getKey());
    }

    public function test_public_detail_hides_unavailable_hotels_and_uses_only_approved_reviews_for_average(): void
    {
        $city = $this->createCity(['name' => 'Sanandaj', 'slug' => 'sanandaj']);
        $hotel = $this->createHotel($city, ['name' => 'Published Hotel', 'slug' => 'published-hotel']);
        $this->createReview($hotel, ['rating' => 4, 'is_approved' => true]);
        $this->createReview($hotel, ['rating' => 2, 'is_approved' => true]);
        $this->createReview($hotel, ['rating' => 1, 'is_approved' => false]);

        $this->getJson('/api/v1/hotels/'.$hotel->slug)
            ->assertOk()
            ->assertJsonPath('data.average_rating', 3);

        $inactive = $this->createHotel($city, [
            'name' => 'Inactive Hotel',
            'slug' => 'inactive-hotel',
            'is_active' => false,
        ]);
        $draft = $this->createHotel($city, [
            'name' => 'Draft Hotel',
            'slug' => 'draft-hotel',
            'is_published' => false,
        ]);

        $this->getJson('/api/v1/hotels/'.$inactive->slug)->assertNotFound();
        $this->getJson('/api/v1/hotels/'.$draft->slug)->assertNotFound();
    }

    public function test_public_hotel_search_ignores_unapproved_sort_fields(): void
    {
        $city = $this->createCity();
        $this->createHotel($city, ['name' => 'Alpha Hotel', 'slug' => 'alpha-hotel']);
        $this->createHotel($city, ['name' => 'Zulu Hotel', 'slug' => 'zulu-hotel']);

        $this->getJson('/api/v1/hotels?sort=-name')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Alpha Hotel')
            ->assertJsonPath('data.1.name', 'Zulu Hotel');
    }

    public function test_changing_city_allows_explicitly_clearing_street_but_rejects_omitted_invalid_street(): void
    {
        $this->signInAsAdmin();
        $oldCity = $this->createCity(['name' => 'Shiraz', 'slug' => 'shiraz']);
        $newCity = $this->createCity(['name' => 'Yazd', 'slug' => 'yazd']);
        $street = $this->createStreet($oldCity, ['name' => 'Old Street']);
        $hotel = $this->createHotel($oldCity, ['street_id' => $street->getKey()]);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'city_id' => $newCity->getKey(),
            'name' => $hotel->name,
            'slug' => $hotel->slug,
        ])->assertUnprocessable()->assertJsonValidationErrors('street_id');

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'city_id' => $newCity->getKey(),
            'street_id' => null,
            'name' => $hotel->name,
            'slug' => $hotel->slug,
        ])->assertOk()->assertJsonPath('data.street', null);
    }

    public function test_admin_hotel_show_and_update_return_amenities_from_pivot(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Kerman', 'slug' => 'kerman']);
        $category = $this->createAmenityCategory();
        $pool = $this->createAmenity($category, ['name' => 'Pool', 'slug' => 'pool']);
        $wifi = $this->createAmenity($category, ['name' => 'Wifi', 'slug' => 'wifi']);
        $hotel = $this->createHotel($city);
        $hotel->amenities()->sync([$pool->getKey()]);

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey())
            ->assertOk()
            ->assertJsonCount(1, 'data.amenities')
            ->assertJsonPath('data.amenities.0.id', $pool->getKey())
            ->assertJsonPath('data.amenities.0.slug', 'pool');

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'amenity_ids' => [$wifi->getKey()],
        ])->assertOk()
            ->assertJsonCount(1, 'data.amenities')
            ->assertJsonPath('data.amenities.0.id', $wifi->getKey());
    }

    public function test_hotel_creation_rolls_back_when_amenity_sync_fails(): void
    {
        $this->skipUnlessSqlite();
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Tabriz', 'slug' => 'tabriz']);
        $category = $this->createAmenityCategory();
        $amenity = $this->createAmenity($category);
        DB::statement("CREATE TRIGGER fail_amenity_hotel BEFORE INSERT ON amenity_hotel BEGIN SELECT RAISE(ABORT, 'forced failure'); END");

        $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(),
            'name' => 'Transactional Hotel',
            'slug' => 'transactional-hotel',
            'amenity_ids' => [$amenity->getKey()],
        ])->assertInternalServerError();

        $this->assertDatabaseMissing('hotels', ['slug' => 'transactional-hotel']);
    }

    public function test_hotel_update_rolls_back_when_amenity_sync_fails(): void
    {
        $this->skipUnlessSqlite();
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Karaj', 'slug' => 'karaj']);
        $hotel = $this->createHotel($city);
        $category = $this->createAmenityCategory();
        $amenity = $this->createAmenity($category);
        DB::statement("CREATE TRIGGER fail_amenity_hotel BEFORE INSERT ON amenity_hotel BEGIN SELECT RAISE(ABORT, 'forced failure'); END");

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'name' => 'Should Roll Back',
            'amenity_ids' => [$amenity->getKey()],
        ])->assertInternalServerError();

        $this->assertDatabaseHas('hotels', ['id' => $hotel->getKey(), 'name' => $hotel->name]);
        $this->assertDatabaseMissing('amenity_hotel', ['hotel_id' => $hotel->getKey(), 'amenity_id' => $amenity->getKey()]);
    }
    public function test_street_update_preserves_omitted_value_and_validates_city_scoped_values(): void
    {
        $this->signInAsAdmin();
        $oldCity = $this->createCity(['name' => 'Semnan', 'slug' => 'semnan']);
        $newCity = $this->createCity(['name' => 'Arak', 'slug' => 'arak']);
        $oldStreet = $this->createStreet($oldCity, ['name' => 'Old Street']);
        $newStreet = $this->createStreet($newCity, ['name' => 'New Street']);
        $hotel = $this->createHotel($oldCity, ['street_id' => $oldStreet->getKey()]);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), ['name' => 'Still in Old City'])
            ->assertOk()
            ->assertJsonPath('data.street.id', $oldStreet->getKey());

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'city_id' => $newCity->getKey(),
            'street_id' => $newStreet->getKey(),
        ])->assertOk()->assertJsonPath('data.street.id', $newStreet->getKey());

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'city_id' => $oldCity->getKey(),
            'street_id' => $newStreet->getKey(),
        ])->assertUnprocessable()->assertJsonValidationErrors('street_id');

        $streetlessHotel = $this->createHotel($oldCity, [
            'name' => 'Streetless Hotel',
            'slug' => 'streetless-hotel',
        ]);

        $this->patchJson('/api/v1/admin/hotels/'.$streetlessHotel->getKey(), [
            'city_id' => $newCity->getKey(),
        ])->assertOk()->assertJsonPath('data.street', null);
    }

}
