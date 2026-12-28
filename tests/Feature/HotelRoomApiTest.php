<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class HotelRoomApiTest extends DomainApiTestCase
{
    public function test_admin_creates_and_updates_room_with_nested_meal_plans(): void
    {
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $url = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms';
        $created = $this->postJson($url, [
            'name' => 'Twin Room', 'base_capacity' => 2, 'extra_capacity' => 1, 'bed_count' => 2,
            'sort_order' => 10, 'meal_plans' => [
                ['meal_plan_type' => 'room_only', 'sort_order' => 10],
                ['meal_plan_type' => 'breakfast', 'sort_order' => 20],
            ],
        ])->assertCreated()->assertJsonPath('data.bed_count', 2)
            ->assertJsonPath('data.meal_plans.0.meal_plan_type', 'room_only')
            ->assertJsonPath('data.meal_plans.1.meal_plan_type', 'breakfast');
        $roomId = $created->json('data.id');
        $this->assertDatabaseCount('room_meal_plans', 2);
        $this->patchJson($url.'/'.$roomId, ['name' => 'Updated Twin', 'sort_order' => 5])
            ->assertOk()->assertJsonPath('data.name', 'Updated Twin')->assertJsonPath('data.sort_order', 5);
    }

    public function test_room_create_requires_valid_unique_meal_plan_types_and_rolls_back_nested_failure(): void
    {
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $url = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms';
        $payload = ['name' => 'Family Room', 'base_capacity' => 3, 'meal_plans' => [['meal_plan_type' => 'breakfast']]];
        $this->postJson($url, array_merge($payload, ['meal_plans' => []]))->assertUnprocessable()->assertJsonValidationErrors('meal_plans');
        $this->postJson($url, array_merge($payload, ['meal_plans' => [['meal_plan_type' => 'invalid']]]))->assertUnprocessable()->assertJsonValidationErrors('meal_plans.0.meal_plan_type');
        $this->postJson($url, array_merge($payload, ['meal_plans' => [['meal_plan_type' => 'breakfast'], ['meal_plan_type' => 'breakfast']]]))->assertUnprocessable();
        $this->postJson($url, array_merge($payload, ['meal_plans' => [['meal_plan_type' => 'breakfast', 'is_active' => false]]]))
            ->assertUnprocessable()->assertJsonValidationErrors('meal_plans');

        $this->skipUnlessSqlite();
        DB::statement("CREATE TRIGGER fail_room_plan BEFORE INSERT ON room_meal_plans BEGIN SELECT RAISE(ABORT, 'forced failure'); END");
        $this->withoutExceptionHandling();
        try {
            $this->postJson($url, ['name' => 'Must Roll Back', 'base_capacity' => 2, 'meal_plans' => [['meal_plan_type' => 'breakfast']]]);
        } catch (\Throwable) {
            // The database trigger forces the nested insert to fail.
        }
        $this->assertDatabaseMissing('rooms', ['hotel_id' => $hotel->getKey(), 'name' => 'Must Roll Back']);
    }

    public function test_meal_plan_crud_is_scoped_unique_and_preserves_a_valid_plan(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $otherRoom = $this->createRoom($otherHotel);
        $base = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans';
        $existing = $room->mealPlans()->firstOrFail();
        $new = $this->postJson($base, ['meal_plan_type' => 'breakfast', 'sort_order' => 15])->assertCreated()->json('data');
        $this->postJson($base, ['meal_plan_type' => 'breakfast'])->assertUnprocessable()->assertJsonValidationErrors('meal_plan_type');
        $this->patchJson($base.'/'.$new['id'], ['meal_plan_type' => 'half_board', 'sort_order' => 25])->assertOk()->assertJsonPath('data.meal_plan_type', 'half_board');
        $this->getJson('/api/v1/admin/hotels/'.$otherHotel->getKey().'/rooms/'.$otherRoom->getKey().'/meal-plans/'.$new['id'])->assertNotFound();
        $this->deleteJson($base.'/'.$new['id'])->assertOk();
        $this->deleteJson($base.'/'.$existing->getKey())->assertUnprocessable()->assertJsonValidationErrors('meal_plans');
    }

    public function test_active_room_cannot_be_left_without_an_active_plan(): void
    {
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $url = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans/'.$plan->getKey();
        $this->patchJson($url, ['is_active' => false])->assertUnprocessable()->assertJsonValidationErrors('is_active');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey(), ['is_active' => true])->assertOk();
        $this->patchJson($url, ['is_active' => false])->assertUnprocessable();
    }

    public function test_public_room_and_hotel_expose_only_active_room_plan_options(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city, ['is_active' => true, 'is_published' => true]);
        $room = $this->createRoom($hotel, ['is_active' => true]);
        $room->mealPlans()->create(['name' => 'breakfast', 'meal_plan_type' => 'breakfast', 'is_active' => true]);
        $url = '/api/v1/rooms/'.$room->getKey();
        $this->getJson($url)->assertOk()->assertJsonPath('data.id', $room->getKey())->assertJsonCount(2, 'data.meal_plans');
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonCount(2, 'data.rooms')
            ->assertJsonPath('data.rooms.0.room_id', $room->getKey());
        $room->mealPlans()->update(['is_active' => false]);
        $this->getJson($url)->assertNotFound();
    }

    public function test_new_meal_plan_preserves_existing_values_and_is_available_publicly(): void
    {
        $this->signInAsAdmin();
        $this->getJson('/api/v1/admin/meal-plan-types')->assertOk()->assertJsonPath('data', [
            ['value' => 'breakfast', 'label' => 'با صبحانه'],
            ['value' => 'breakfast_lunch', 'label' => 'با صبحانه و ناهار'],
            ['value' => 'full_board', 'label' => 'با سه وعده غذایی'],
            ['value' => 'room_only', 'label' => 'بدون وعده غذایی'],
            ['value' => 'half_board', 'label' => 'نیم‌برد'],
            ['value' => 'all_inclusive', 'label' => 'آل اینکلوسیو'],
        ]);
        $hotel = $this->createHotel($this->createCity(), ['is_active' => true, 'is_published' => true]);
        $room = $this->createRoom($hotel, ['is_active' => true]);
        $old = $room->mealPlans()->firstOrFail();
        $base = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans';
        $new = $this->postJson($base, ['meal_plan_type' => 'breakfast_lunch', 'sort_order' => 15])
            ->assertCreated()->assertJsonPath('data.meal_plan_type', 'breakfast_lunch')->json('data');
        $this->postJson($base, ['meal_plan_type' => 'breakfast_lunch'])
            ->assertUnprocessable()->assertJsonValidationErrors('meal_plan_type');
        $this->assertDatabaseHas('room_meal_plans', ['id' => $old->getKey(), 'meal_plan_type' => $old->meal_plan_type->value]);
        $this->getJson('/api/v1/rooms/'.$room->getKey())->assertOk()
            ->assertJsonFragment(['meal_plan_type' => 'breakfast_lunch']);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonFragment(['meal_plan_type' => 'breakfast_lunch']);
        $this->assertDatabaseHas('room_meal_plans', ['id' => $new['id'], 'room_id' => $room->getKey()]);
    }

    public function test_meal_plan_types_are_fixed_and_rooms_with_price_history_cannot_be_deleted(): void
    {
        $this->signInAsAdmin();
        $this->getJson('/api/v1/admin/meal-plan-types')->assertOk()->assertJsonCount(6, 'data');
        $hotel = $this->createHotel($this->createCity());
        $room = $this->createRoom($hotel);
        DB::table('rooms')->where('id', $room->getKey())->update(['first_priced_at' => now()]);
        $this->deleteJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey())
            ->assertUnprocessable()->assertJsonValidationErrors('room');
        $this->assertDatabaseHas('rooms', ['id' => $room->getKey()]);
    }
}
