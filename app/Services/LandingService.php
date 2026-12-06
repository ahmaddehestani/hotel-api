<?php

namespace App\Services;

use App\Models\Landing;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class LandingService
{
    public function create(array $data): Landing
    {
        return app(SlugReservationService::class)->create('landing', Landing::class, $this->normalizePublicationTime($data));
    }

    public function update(Landing $landing, array $data): Landing
    {
        return app(SlugReservationService::class)->update('landing', $landing, $this->normalizePublicationTime($data));
    }

    public function replaceHotels(Landing $landing, array $hotelIds): Landing
    {
        return DB::transaction(function () use ($landing, $hotelIds): Landing {
            $landing = Landing::query()->lockForUpdate()->findOrFail($landing->getKey());
            $sync = [];

            foreach (array_values($hotelIds) as $order => $hotelId) {
                $sync[(int) $hotelId] = ['sort_order' => $order];
            }

            $landing->hotels()->sync($sync);

            return $landing->refresh();
        });
    }

    public function hotelRelations(): array
    {
        return [
            'hotels' => fn ($query) => $query
                ->where('is_active', true)
                ->where('is_published', true)
                ->with(['city.province.featuredImageMedia', 'city.featuredImageMedia', 'featuredImageMedia'])
                ->withAvg('approvedReviews', 'rating'),
        ];
    }

    private function normalizePublicationTime(array $data): array
    {
        if (array_key_exists('published_at', $data) && $data['published_at'] !== null) {
            $data['published_at'] = CarbonImmutable::parse($data['published_at'])->utc();
        }

        return $data;
    }
}
