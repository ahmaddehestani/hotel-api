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
        // Keep SQL expression nesting shallow for SQLite. Normalise the most
        // common whitespace variants; uncommon Unicode whitespace is a known limitation.
        $tab = "\t";
        $nbsp = "\u{00A0}";
        $normalized = "REPLACE(REPLACE(REPLACE(REPLACE($column, 'ي', 'ی'), 'ك', 'ک'), '{$tab}', ' '), '{$nbsp}', ' ')";
        $normalized = "TRIM(REPLACE(REPLACE($normalized, '  ', ' '), '  ', ' '))";
        return $query->whereRaw("$normalized LIKE ? ESCAPE '!'", ['%'.$escaped.'%'])
            ->orderByRaw("CASE WHEN $normalized = ? THEN 0 WHEN $normalized LIKE ? ESCAPE '!' THEN 1 ELSE 2 END", [$term, $escaped.'%'])
            ->orderBy($column)->orderBy($query->getModel()->getTable().'.id')->limit($limit)->get();
    }
}
