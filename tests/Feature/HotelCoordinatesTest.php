<?php

namespace Tests\Feature;

use App\Models\Hotel;
use Tests\Support\DomainApiTestCase;

class HotelCoordinatesTest extends DomainApiTestCase
{
    public function test_admin_can_create_update_and_clear_coordinates_and_public_detail_returns_numbers(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $response = $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(),
            'name' => 'Coordinate Hotel',
            'slug' => 'coordinate-hotel',
            'latitude' => 36.29723456,
            'longitude' => 59.60671234,
            'is_active' => true,
            'is_published' => true,
        ])->assertCreated()
            ->assertJsonPath('data.latitude', 36.29723456)
            ->assertJsonPath('data.longitude', 59.60671234);

        $id = $response->json('data.id');
        $url = '/api/v1/admin/hotels/'.$id;
        $public = '/api/v1/hotels/coordinate-hotel';

        $hotel = Hotel::query()->findOrFail($id);
        $this->assertSame('36.29723456', $hotel->latitude);
        $this->assertSame('59.60671234', $hotel->longitude);

        $this->getJson($public)->assertOk()
            ->assertJsonPath('data.latitude', 36.29723456)
            ->assertJsonPath('data.longitude', 59.60671234);
        $this->getJson($url)->assertOk()->assertJsonPath('data.latitude', 36.29723456);
        $this->getJson('/api/v1/admin/hotels?q=Coordinate Hotel')->assertOk()
            ->assertJsonPath('data.0.longitude', 59.60671234);

        $this->patchJson($url, ['latitude' => 0])->assertOk()
            ->assertJsonPath('data.latitude', 0)
            ->assertJsonPath('data.longitude', 59.60671234);
        $this->patchJson($url, ['name' => 'Updated Coordinate Hotel'])->assertOk()
            ->assertJsonPath('data.latitude', 0)
            ->assertJsonPath('data.longitude', 59.60671234);
        $this->patchJson($url, ['latitude' => null])->assertUnprocessable()
            ->assertJsonValidationErrors('latitude');
        $this->patchJson($url, ['latitude' => null, 'longitude' => null])->assertOk()
            ->assertJsonPath('data.latitude', null)
            ->assertJsonPath('data.longitude', null);
        $this->getJson($public)->assertOk()
            ->assertJsonPath('data.latitude', null)
            ->assertJsonPath('data.longitude', null);
        $this->assertDatabaseHas('hotels', ['id' => $id, 'latitude' => null, 'longitude' => null]);
    }

    public function test_coordinates_are_optional_and_single_coordinate_or_invalid_range_is_rejected(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $data = ['city_id' => $city->getKey(), 'name' => 'Coordinate Validation', 'slug' => 'coordinate-validation'];

        foreach ([
            [['latitude' => 0], 'longitude'],
            [['longitude' => 0], 'latitude'],
            [['latitude' => 90.01, 'longitude' => 0], 'latitude'],
            [['latitude' => -90.01, 'longitude' => 0], 'latitude'],
            [['latitude' => 0, 'longitude' => 180.01], 'longitude'],
            [['latitude' => 0, 'longitude' => -180.01], 'longitude'],
            [['latitude' => 'invalid', 'longitude' => 0], 'latitude'],
            [['latitude' => 0, 'longitude' => []], 'longitude'],
        ] as [$coordinates, $error]) {
            $this->postJson('/api/v1/admin/hotels', $data + $coordinates)
                ->assertUnprocessable()->assertJsonValidationErrors($error);
        }

        $response = $this->postJson('/api/v1/admin/hotels', $data)->assertCreated()
            ->assertJsonPath('data.latitude', null)->assertJsonPath('data.longitude', null);
        $url = '/api/v1/admin/hotels/'.$response->json('data.id');
        $this->patchJson($url, ['longitude' => 0])->assertUnprocessable()->assertJsonValidationErrors('latitude');
        $this->putJson($url, ['latitude' => -90, 'longitude' => 180])->assertOk()
            ->assertJsonPath('data.latitude', -90)->assertJsonPath('data.longitude', 180);
        $this->patchJson($url, ['longitude' => -180])->assertOk()
            ->assertJsonPath('data.longitude', -180);
    }

    public function test_legacy_hotel_has_null_coordinates_and_update_requires_admin(): void
    {
        $hotel = $this->createHotel($this->createCity());
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonPath('data.latitude', null)->assertJsonPath('data.longitude', null);
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'latitude' => 0, 'longitude' => 0,
        ])->assertUnauthorized();
    }
}
