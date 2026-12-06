<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class GeoHotelSlugService
{
    public function update(Model $owner, array $data, string $type): Model
    {
        return app(SlugReservationService::class)->update($type, $owner, $data);
    }
}
