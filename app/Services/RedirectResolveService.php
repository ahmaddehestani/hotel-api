<?php

namespace App\Services;

use App\Models\{Article, Attraction, City, Hotel, Landing, Province};
use Illuminate\Support\Facades\DB;

class RedirectResolveService
{
    private const TYPES = [
        'hotels' => [Hotel::class, 'hotel'], 'articles' => [Article::class, 'article'],
        'landings' => [Landing::class, 'landing'], 'attractions' => [Attraction::class, 'attraction'],
        'cities' => [City::class, 'city'], 'provinces' => [Province::class, 'province'],
    ];

    public function resolve(string $path): ?array
    {
        if (! preg_match('~^/(hotels|articles|landings|attractions|cities|provinces)/([\\pL\\pN]+(?:-[\\pL\\pN]+)*)$~u', $path, $parts)) return null;
        [$model, $owner] = self::TYPES[$parts[1]];
        $history = DB::table($owner.'_slug_histories')->where('slug', $parts[2])->first();
        $query = $model::query();
        if (in_array($owner, ['article', 'landing', 'attraction'], true)) $query->publiclyAvailable();
        if ($owner === 'hotel') $query->where('is_active', true)->where('is_published', true);
        $item = $history ? $query->whereKey($history->{$owner.'_id'})->first() : $query->where('slug', $parts[2])->first();
        if (! $item) return null;
        $destination = '/'.$parts[1].'/'.$item->slug;
        if ($history && $destination === $path) return null;
        return ['requested_path' => $path, 'destination_path' => $destination,
            'type' => $history ? 'redirect' : 'current', 'status_code' => $history ? 301 : null];
    }
}
