<?php

namespace App\Services;

use App\Models\City;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Builder;

class AutocompleteService
{
    public function search(string $search): array
    {
        $term = str_replace(['ي', 'ك'], ['ی', 'ک'], $search);
        // Escape the LIKE metacharacters using an explicit, portable escape character.
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);
        $limit = max(1, min((int) config('autocomplete.limit', 10), 50));
        $cities = City::query()->select(['id', 'name', 'slug']);
        $hotels = Hotel::query()->select(['id', 'name', 'slug', 'city_id'])
            ->where('is_active', true)->where('is_published', true)
            ->with('city:id,name,slug');
        return [
            'cities' => $this->match($cities, $term, $escaped, $limit),
            'hotels' => $this->match($hotels, $term, $escaped, $limit),
        ];
    }

    private function match(Builder $query, string $term, string $escaped, int $limit)
    {
        // Identifiers are constant, never derived from user input. Repeated REPLACE
        // collapses runs of ordinary spaces without changing stored names.
        $column = $query->getModel()->getTable().'.name';
        $normalized = "REPLACE(REPLACE($column, 'ي', 'ی'), 'ك', 'ک')";
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{FEFF}"] as $space) {
            $normalized = "REPLACE($normalized, '".$space."', ' ')";
        }
        // Four passes collapse runs up to sixteen spaces.
        for ($i = 0; $i < 4; $i++) $normalized = "REPLACE($normalized, '  ', ' ')";
        $normalized = "TRIM($normalized)";
        return $query->whereRaw("$normalized LIKE ? ESCAPE '!'", ['%'.$escaped.'%'])
            ->orderByRaw("CASE WHEN $normalized = ? THEN 0 WHEN $normalized LIKE ? ESCAPE '!' THEN 1 ELSE 2 END", [$term, $escaped.'%'])
            ->orderBy($column)->orderBy($query->getModel()->getTable().'.id')->limit($limit)->get();
    }
}
