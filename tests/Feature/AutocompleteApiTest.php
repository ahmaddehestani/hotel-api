<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class AutocompleteApiTest extends DomainApiTestCase
{
    public function test_search_requires_query_and_matches_persian_variants(): void
    {
        $this->getJson('/api/v1/autocomplete?q=a')->assertUnprocessable();
        $city = $this->createCity(['name' => 'كيش', 'slug' => 'kish']);
        $hotel = $this->createHotel($city, ['name' => 'هتل کیش', 'slug' => 'kish-hotel']);
        $this->createHotel($city, ['name' => 'هتل کیش مخفی', 'slug' => 'hidden-kish', 'is_published' => false]);
        $this->getJson('/api/v1/autocomplete?q='.urlencode('کیش'))->assertOk()
            ->assertJsonPath('data.cities.0.id', $city->id)->assertJsonPath('data.hotels.0.id', $hotel->id)
            ->assertJsonCount(1, 'data.hotels')->assertJsonMissingPath('data.hotels.0.description');
    }

    public function test_wildcards_are_treated_as_literals(): void
    {
        $this->createCity(['name' => 'مشهد', 'slug' => 'mashhad']);
        $this->getJson('/api/v1/autocomplete?q=%25%25')->assertOk()->assertJsonCount(0, 'data.cities');
    }
    public function test_results_rank_exact_then_prefix_then_substring_and_normalize_spaces(): void
    {
        $exact = $this->createCity(['name' => "كيش", 'slug' => 'exact-kish']);
        $prefix = $this->createCity(['name' => "کیش  نو", 'slug' => 'prefix-kish']);
        $partial = $this->createCity(['name' => "جزیره کیش", 'slug' => 'partial-kish']);
        $this->getJson('/api/v1/autocomplete?q='.urlencode(' کیش '))->assertOk()
            ->assertJsonPath('data.cities.0.id', $exact->id)
            ->assertJsonPath('data.cities.1.id', $prefix->id)
            ->assertJsonPath('data.cities.2.id', $partial->id);
        $this->getJson('/api/v1/autocomplete?q='.urlencode("کیش\u{00A0}نو"))->assertOk()
            ->assertJsonPath('data.cities.0.id', $prefix->id);
    }

    public function test_result_limit_and_inactive_hotels(): void
    {
        config(['autocomplete.limit' => 2]);
        $city = $this->createCity(['name' => 'مشهد', 'slug' => 'search-mashhad']);
        foreach (range(1, 3) as $index) {
            $this->createHotel($city, ['name' => 'هتل مشهد '.$index, 'slug' => 'search-hotel-'.$index]);
        }
        $this->createHotel($city, ['name' => 'هتل مشهد غیرفعال', 'slug' => 'search-inactive', 'is_active' => false]);
        $this->getJson('/api/v1/autocomplete?q='.urlencode('مشهد'))->assertOk()->assertJsonCount(2, 'data.hotels');
    }
}
