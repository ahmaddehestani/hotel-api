<?php

namespace App\Services;

use App\Enums\SeoOwnerType;
use App\Enums\SeoStaticPage;
use App\Models\{Article, Attraction, City, Hotel, Landing, Province, SeoMetadata};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SeoMetadataService
{
    private const MODELS = [
        'hotel' => Hotel::class, 'article' => Article::class, 'landing' => Landing::class,
        'attraction' => Attraction::class, 'city' => City::class, 'province' => Province::class,
    ];

    public function owner(string $type, string $key, bool $lock = false): Model|string
    {
        $kind = SeoOwnerType::tryFrom($type);
        abort_unless($kind !== null, 404);
        if ($kind === SeoOwnerType::StaticPage) {
            abort_unless(SeoStaticPage::tryFrom($key) !== null, 404);
            return $key;
        }
        abort_unless(ctype_digit($key) && (int) $key > 0 && (string) (int) $key === $key, 404);
        $query = self::MODELS[$type]::query();
        if ($lock) $query->lockForUpdate();
        return $query->findOrFail((int) $key);
    }

    public function read(string $type, string $key): array
    {
        $owner = $this->owner($type, $key);
        $metadata = SeoMetadata::query()->with('ogImage')->where('owner_type', $type)->where('owner_key', $key)->first();
        return ['override' => $metadata, 'resolved' => app(SeoFallbackService::class)->resolve($owner, $metadata)];
    }

    public function save(string $type, string $key, array $data): array
    {
        DB::transaction(function () use ($type, $key, $data): void {
            $owner = $this->owner($type, $key, true);
            if (isset($data['og_image_id'])) {
                $media = Media::query()->whereKey($data['og_image_id'])->first();
                if (! $owner instanceof Model || ! $media || $media->model_type !== $owner->getMorphClass()
                    || (string) $media->model_id !== (string) $owner->getKey()
                    || ! in_array($media->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    throw ValidationException::withMessages(['og_image_id' => 'The image must belong to this owner and be a supported image.']);
                }
            }
            SeoMetadata::query()->updateOrCreate(['owner_type' => $type, 'owner_key' => $key], $data);
        }, 3);
        return $this->read($type, $key);
    }

    public function delete(string $type, string $key): void
    {
        DB::transaction(function () use ($type, $key): void {
            $this->owner($type, $key, true);
            SeoMetadata::query()->where('owner_type', $type)->where('owner_key', $key)->delete();
        }, 3);
    }
}
