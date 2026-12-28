<?php

namespace Tests\Feature;

use App\Services\PricingService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class Phase08PricingTest extends DomainApiTestCase
{
    public function test_breakfast_lunch_uses_existing_daily_price_and_quote_contract(): void
    {
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $room = $this->createRoom($hotel);
        $old = $room->mealPlans()->firstOrFail();
        $old->update(['base_price' => 999]);
        $base = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans";
        $plan = $this->postJson($base, ['meal_plan_type' => 'breakfast_lunch', 'base_price' => 150])
            ->assertCreated()->assertJsonPath('data.meal_plan_type', 'breakfast_lunch')->json('data');
        $today = CarbonImmutable::today('Asia/Tehran');
        $date = $today->toDateString();
        $this->patchJson($base.'/'.$plan['id'].'/daily-prices/'.$date, ['original_price' => 150, 'final_price' => 120])
            ->assertOk()->assertJsonPath('data.final_price', 120);
        $this->getJson('/api/v1/meal-plans/'.$plan['id'].'/quote?check_in='.$date.'&check_out='.$today->addDay()->toDateString())
            ->assertOk()->assertJsonPath('data.total_price', 120);
        $this->assertSame(999, $old->fresh()->base_price);
    }

    public function test_daily_price_zero_discount_quote_and_missing_night_are_distinct(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $range = $hotel->childAgeRanges()->create(['min_age' => 0, 'max_age' => 4]);
        $plan->update(['base_price' => 1000000]);
        $today = CarbonImmutable::today('Asia/Tehran')->toDateString();
        $tomorrow = CarbonImmutable::today('Asia/Tehran')->addDay()->toDateString();
        $base = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/";

        $this->patchJson($base.$today, ['original_price' => 100, 'final_price' => 0, 'extra_person_price' => 700, 'child_prices' => [['age_range_id' => $range->id, 'price' => 500]]])->assertOk()
            ->assertJsonPath('data.discount_percent', 100)->assertJsonPath('data.final_price', 0);
        $this->patchJson($base.$tomorrow, ['original_price' => 100, 'final_price' => 50])->assertOk()
            ->assertJsonPath('data.discount_percent', 50);

        $this->getJson("/api/v1/meal-plans/{$plan->id}/quote?check_in={$today}&check_out=".CarbonImmutable::today('Asia/Tehran')->addDays(2)->toDateString())
            ->assertOk()->assertJsonPath('data.is_complete', true)->assertJsonPath('data.total_price', 50)->assertJsonPath('data.daily_prices.0.final_price', 0);

        $this->deleteJson($base.$tomorrow)->assertOk();
        $this->getJson("/api/v1/meal-plans/{$plan->id}/quote?check_in={$today}&check_out=".CarbonImmutable::today('Asia/Tehran')->addDays(2)->toDateString())
            ->assertOk()->assertJsonPath('data.is_complete', false)->assertJsonPath('data.total_price', null)->assertJsonPath('data.average_nightly_price', null);
        $this->assertNotNull($room->fresh()->first_priced_at);
        $this->assertNotNull($plan->fresh()->first_priced_at);
    }

    public function test_bulk_prices_are_atomic_support_weekdays_and_preserve_omitted_values(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $from = CarbonImmutable::today('Asia/Tehran')->addDays(2);
        $to = $from->addDays(6);
        $url = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/bulk";

        $this->patchJson($url, ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'weekdays' => [$from->dayOfWeekIso], 'original_price' => 900, 'final_price' => 800, 'extra_person_price' => 0])
            ->assertOk()->assertJsonPath('data.updated_days', 1);
        $rate = $plan->dailyPrices()->firstOrFail();
        $this->patchJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/{$rate->date->format('Y-m-d')}", ['final_price' => 700])
            ->assertOk()->assertJsonPath('data.original_price', 900)->assertJsonPath('data.extra_person_price', 0);
        $this->patchJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/{$rate->date->format('Y-m-d')}", ['extra_person_price' => null])
            ->assertOk()->assertJsonPath('data.extra_person_price', null);

        $badFrom = $from->addDays(8);
        $this->patchJson($url, ['from' => $badFrom->toDateString(), 'to' => $badFrom->addDay()->toDateString(), 'original_price' => 10, 'final_price' => 11])
            ->assertUnprocessable();
        $this->assertSame(1, $plan->dailyPrices()->count());
        $this->assertSame(1, DB::table('room_daily_prices')->count());

        $this->skipUnlessSqlite();
        $rollbackFrom = $from->addDays(10);
        $rollbackTo = $rollbackFrom->addDay();
        $weekdays = [$rollbackFrom->dayOfWeekIso, $rollbackTo->dayOfWeekIso];
        DB::statement("CREATE TRIGGER fail_second_bulk_price BEFORE INSERT ON room_daily_prices WHEN NEW.date = '{$rollbackTo->toDateString()}' BEGIN SELECT RAISE(ABORT, 'forced pricing failure'); END");
        $this->patchJson($url, ['from' => $rollbackFrom->toDateString(), 'to' => $rollbackTo->toDateString(), 'weekdays' => $weekdays, 'original_price' => 900, 'final_price' => 800])
            ->assertStatus(500);
        DB::statement('DROP TRIGGER fail_second_bulk_price');
        $this->assertSame(1, DB::table('room_daily_prices')->count(), 'A failure after the first insert must roll back the entire bulk operation.');
    }

    public function test_child_age_ranges_do_not_overlap_and_old_rate_snapshots_survive_edits_and_deletion(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $rangeUrl = "/api/v1/admin/hotels/{$hotel->id}/child-age-ranges";
        $range = $this->postJson($rangeUrl, ['min_age' => 0, 'max_age' => 2])->assertCreated()->json('data');
        $this->postJson($rangeUrl, ['min_age' => 2, 'max_age' => 5])->assertUnprocessable();

        $date = CarbonImmutable::today('Asia/Tehran')->addDay()->toDateString();
        $priceUrl = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/{$date}";
        $this->patchJson($priceUrl, ['original_price' => 500, 'final_price' => 450, 'child_prices' => [['age_range_id' => $range['id'], 'price' => 0]]])->assertOk();
        $this->patchJson($rangeUrl.'/'.$range['id'], ['min_age' => 1, 'max_age' => 3])->assertOk();
        $this->deleteJson($rangeUrl.'/'.$range['id'])->assertOk();
        $child = DB::table('room_daily_child_prices')->first();
        $this->assertNull($child->age_range_id);
        $this->assertSame(0, (int) $child->min_age);
        $this->assertSame(2, (int) $child->max_age);
        $this->assertSame(0, (int) $child->price);
    }

    public function test_price_history_prevents_room_and_plan_removal_and_plan_type_changes(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        DB::table('rooms')->where('id', $room->id)->update(['first_priced_at' => now()]);
        DB::table('room_meal_plans')->where('id', $plan->id)->update(['first_priced_at' => now()]);

        $this->deleteJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}")->assertUnprocessable();
        $this->deleteJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}")->assertUnprocessable();
        $this->patchJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}", ['meal_plan_type' => 'breakfast'])
            ->assertUnprocessable()->assertJsonValidationErrors('meal_plan_type');
        $this->assertDatabaseHas('room_meal_plans', ['id' => $plan->id]);
    }

    public function test_hotel_listing_selects_same_plan_and_sorts_unknown_prices_last(): void
    {
        $city = $this->createCity();
        $cheapHotel = $this->createHotel($city);
        $cheapRoom = $this->createRoom($cheapHotel);
        $cheapPlan = $this->createMealPlan($cheapRoom);
        $cheapPlan->update(['base_price' => 0]);

        $unknownHotel = $this->createHotel($city);
        $unknownRoom = $this->createRoom($unknownHotel);
        $unknownPlan = $this->createMealPlan($unknownRoom);
        $response = $this->getJson('/api/v1/hotels?sort_by=price_asc')->assertOk();
        $this->assertSame(0, $response->json('data.0.display_price'));
        $this->assertSame($cheapPlan->id, $response->json('data.0.room_meal_plan_id'));
        $this->assertNull($response->json('data.1.display_price'));
        $this->assertSame($unknownPlan->id, $response->json('data.1.room_meal_plan_id'));
        $pageOne = $this->getJson('/api/v1/hotels?sort_by=price_asc&per_page=1')->assertOk();
        $this->assertSame(2, $pageOne->json('meta.total'));
        $this->assertSame($cheapHotel->slug, $pageOne->json('data.0.slug'));
        $this->assertNull($this->getJson('/api/v1/hotels?sort_by=price_asc&per_page=1&page=2')->assertOk()->json('data.0.display_price'));
        $this->getJson('/api/v1/hotels?meal_plan=breakfast&min_price=1')->assertOk()->assertJsonFragment(['slug' => $unknownHotel->slug]);
    }

    public function test_stay_price_filter_uses_one_complete_plan_and_keeps_only_truly_unknown_prices(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $from = CarbonImmutable::today('Asia/Tehran')->addDay();
        $secondNight = $from->addDay();
        $checkout = $from->addDays(2);
        $knownHotel = $this->createHotel($city);
        $knownRoom = $this->createRoom($knownHotel);
        $completePlan = $this->createMealPlan($knownRoom, ['base_price' => 0]);
        $incompleteRoom = $this->createRoom($knownHotel);
        $incompletePlan = $this->createMealPlan($incompleteRoom);
        $service = app(PricingService::class);
        foreach ([$from, $secondNight] as $night) {
            $service->saveDay($knownHotel, $knownRoom, $completePlan, $night->toDateString(), ['original_price' => 120, 'final_price' => 100]);
        }
        $service->saveDay($knownHotel, $incompleteRoom, $incompletePlan, $from->toDateString(), ['original_price' => 1, 'final_price' => 1]);

        $unknownHotel = $this->createHotel($city);
        $unknownRoom = $this->createRoom($unknownHotel);
        $this->createMealPlan($unknownRoom);

        $outOfRangeHotel = $this->createHotel($city);
        $outOfRangeRoom = $this->createRoom($outOfRangeHotel);
        $outOfRangePlan = $this->createMealPlan($outOfRangeRoom);
        foreach ([$from, $secondNight] as $night) {
            $service->saveDay($outOfRangeHotel, $outOfRangeRoom, $outOfRangePlan, $night->toDateString(), ['original_price' => 250, 'final_price' => 200]);
        }
        $outOfRangeUnknownRoom = $this->createRoom($outOfRangeHotel);
        $this->createMealPlan($outOfRangeUnknownRoom); // An unpriced eligible plan must not mask known prices outside the requested range.

        $response = $this->getJson('/api/v1/hotels?meal_plan=breakfast&check_in='.$from->toDateString().'&check_out='.$checkout->toDateString().'&min_price=50&max_price=100&sort_by=price_asc')->assertOk();
        $this->assertSame([$knownHotel->slug, $unknownHotel->slug], array_column($response->json('data'), 'slug'));
        $this->assertSame(100, $response->json('data.0.display_price'));
        $this->assertSame(200, $response->json('data.0.total_price'));
        $this->assertSame($completePlan->id, $response->json('data.0.room_meal_plan_id'));
        $this->assertNull($response->json('data.1.display_price'));
        $this->assertNotSame($incompletePlan->id, $response->json('data.0.room_meal_plan_id'));
    }

    public function test_stay_price_filters_compare_exact_average_before_rounding(): void
    {
        $city = $this->createCity();
        $from = CarbonImmutable::today('Asia/Tehran')->addDay();
        $secondNight = $from->addDay();
        $checkout = $from->addDays(2);

        $fractionalHotel = $this->createHotel($city);
        $fractionalRoom = $this->createRoom($fractionalHotel);
        $fractionalPlan = $this->createMealPlan($fractionalRoom);

        $exactHotel = $this->createHotel($city);
        $exactRoom = $this->createRoom($exactHotel);
        $exactPlan = $this->createMealPlan($exactRoom);
        $service = app(PricingService::class);
        $service->saveDay($fractionalHotel, $fractionalRoom, $fractionalPlan, $from->toDateString(), ['original_price' => 100, 'final_price' => 100]);
        $service->saveDay($fractionalHotel, $fractionalRoom, $fractionalPlan, $secondNight->toDateString(), ['original_price' => 101, 'final_price' => 101]);
        foreach ([$from, $secondNight] as $night) {
            $service->saveDay($exactHotel, $exactRoom, $exactPlan, $night->toDateString(), ['original_price' => 101, 'final_price' => 101]);
        }

        $response = $this->getJson('/api/v1/hotels?check_in='.$from->toDateString().'&check_out='.$checkout->toDateString().'&min_price=101&sort_by=price_asc')->assertOk();
        $this->assertSame([$exactHotel->slug], array_column($response->json('data'), 'slug'));
        $this->assertSame($exactPlan->id, $response->json('data.0.room_meal_plan_id'));
    }

    public function test_discount_rounding_and_zero_original_are_defined(): void
    {
        $service = app(PricingService::class);
        $this->assertSame(67, $service->discountPercent(3, 1));
        $this->assertSame(0, $service->discountPercent(0, 0));
        $this->assertSame(0, $service->discountPercent(100, 100));
    }

    public function test_past_prices_are_readable_but_cannot_be_created_updated_or_deleted(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $yesterday = CarbonImmutable::today('Asia/Tehran')->subDay()->toDateString();
        $base = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/";

        $this->patchJson($base.$yesterday, ['original_price' => 100, 'final_price' => 90])->assertUnprocessable();
        DB::table('room_daily_prices')->insert([
            'room_meal_plan_id' => $plan->id,
            'date' => $yesterday,
            'original_price' => 100,
            'final_price' => 90,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->getJson("/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices?from={$yesterday}&to={$yesterday}")
            ->assertOk()->assertJsonPath('data.prices.0.final_price', 90);
        $this->patchJson($base.$yesterday, ['final_price' => 80])->assertUnprocessable();
        $this->deleteJson($base.$yesterday)->assertUnprocessable();

        $today = CarbonImmutable::today('Asia/Tehran')->toDateString();
        $bulk = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/bulk";
        $this->patchJson($bulk, ['from' => $yesterday, 'to' => $today, 'original_price' => 100, 'final_price' => 90])->assertUnprocessable();
        $this->assertSame(1, DB::table('room_daily_prices')->count());
    }

    public function test_calendar_bulk_and_quote_limits_are_enforced(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $today = CarbonImmutable::today('Asia/Tehran');

        $this->getJson("/api/v1/meal-plans/{$plan->id}/calendar?from={$today->toDateString()}&to={$today->addDays(366)->toDateString()}")
            ->assertUnprocessable();
        $this->getJson("/api/v1/meal-plans/{$plan->id}/quote?check_in={$today->toDateString()}&check_out={$today->addDays(61)->toDateString()}")
            ->assertUnprocessable();

        $this->signInAsAdmin();
        $bulk = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/bulk";
        $this->patchJson($bulk, ['from' => $today->toDateString(), 'to' => $today->addDays(365)->toDateString(), 'original_price' => 100, 'final_price' => 90])
            ->assertUnprocessable();
    }

    public function test_public_pricing_hides_inactive_resources_and_child_prices_are_hotel_scoped(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $plan = $room->mealPlans()->firstOrFail();
        $otherHotel = $this->createHotel($city);
        $ageRange = $otherHotel->childAgeRanges()->create(['min_age' => 0, 'max_age' => 4]);
        $date = CarbonImmutable::today('Asia/Tehran')->toDateString();
        $priceUrl = "/api/v1/admin/hotels/{$hotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/{$date}";
        $foreignPriceUrl = "/api/v1/admin/hotels/{$otherHotel->id}/rooms/{$room->id}/meal-plans/{$plan->id}/daily-prices/{$date}";

        $this->patchJson($priceUrl, ['original_price' => 100, 'final_price' => 90, 'child_prices' => [['age_range_id' => $ageRange->id, 'price' => 0]]])
            ->assertUnprocessable();
        $this->patchJson($foreignPriceUrl, ['original_price' => 100, 'final_price' => 90])->assertNotFound();
        $plan->update(['is_active' => false]);
        $this->getJson("/api/v1/meal-plans/{$plan->id}/calendar?from={$date}&to={$date}")->assertNotFound();
        $plan->update(['is_active' => true]);
        $room->update(['is_active' => false]);
        $this->getJson("/api/v1/meal-plans/{$plan->id}/quote?check_in={$date}&check_out=".CarbonImmutable::today('Asia/Tehran')->addDay()->toDateString())->assertNotFound();
    }
}
