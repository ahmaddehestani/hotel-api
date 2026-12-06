<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GeoHotelSlugService
{
    public function update(Model $owner, array $data, string $type): Model
    {
        return DB::transaction(function () use ($owner, $data, $type): Model {
            $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
            if (isset($data['slug']) && $data['slug'] !== $owner->slug) {
                $history = DB::table($type.'_slug_histories')->where('slug', $data['slug'])->first();
                if ($history) throw ValidationException::withMessages(['slug' => 'The slug is reserved by history.']);
                DB::table($type.'_slug_histories')->insert([
                    $type.'_id' => $owner->getKey(), 'slug' => $owner->slug,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            $owner->update($data);
            return $owner;
        }, 3);
    }
}
