<?php

namespace App\Services;

use App\Models\Attraction;
use App\Models\Hotel;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class AttractionService
{
    public function create(array $data): Attraction
    {
        if (isset($data['published_at'])) $data['published_at'] = CarbonImmutable::parse($data['published_at'])->utc();
        return Attraction::query()->create($data)->refresh();
    }

    public function update(Attraction $attraction, array $data): Attraction
    {
        return DB::transaction(function () use ($attraction, $data): Attraction {
            $attraction = Attraction::query()->lockForUpdate()->findOrFail($attraction->getKey());
            if (isset($data['published_at'])) $data['published_at'] = CarbonImmutable::parse($data['published_at'])->utc();
            if (isset($data['slug']) && $data['slug'] !== $attraction->slug) {
                $attraction->slugHistory()->firstOrCreate(['slug' => $attraction->slug]);
            }
            $attraction->update($data);
            return $attraction->refresh();
        }, 3);
    }

    /** @param array<int, array{attraction_id:int,distance_meters:int}> $items */
    public function replaceHotelAttractions(Hotel $hotel, array $items): void
    {
        DB::transaction(function () use ($hotel, $items): void {
            $hotel = Hotel::query()->lockForUpdate()->findOrFail($hotel->getKey());
            $sync = [];
            foreach (array_values($items) as $order => $item) {
                $sync[(int) $item['attraction_id']] = ['distance_meters' => (int) $item['distance_meters'], 'sort_order' => $order];
            }
            $hotel->attractions()->sync($sync);
        }, 3);
    }
}
