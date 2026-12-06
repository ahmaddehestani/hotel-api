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
}
