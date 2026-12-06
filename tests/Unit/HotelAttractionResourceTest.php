<?php

namespace Tests\Unit;

use App\Http\Resources\HotelAttractionResource;
use App\Models\Attraction;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\Request;
use Tests\TestCase;

class HotelAttractionResourceTest extends TestCase
{
    public function test_distance_meters_from_pivot_is_exposed_without_coercing_null_to_zero(): void
    {
        $attraction = new Attraction(['name' => 'Museum', 'slug' => 'museum']);
        $pivot = new Pivot();
        $pivot->setTable('attraction_hotel');
        $pivot->distance_meters = 1250;
        $pivot->sort_order = 0;
        $attraction->setRelation('pivot', $pivot);

        $resource = new HotelAttractionResource($attraction);
        $this->assertSame(1250, $resource->resolve(Request::create('/'))['distance_meters']);

        $pivot->distance_meters = 0;
        $this->assertSame(0, $resource->resolve(Request::create('/'))['distance_meters']);
    }
}