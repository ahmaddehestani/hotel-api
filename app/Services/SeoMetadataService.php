<?php

namespace App\Services;

use App\Enums\SeoOwnerType;
use App\Enums\SeoStaticPage;
use App\Models\{Article, Attraction, City, Hotel, Landing, Province, SeoMetadata, SeoStaticPageOwner};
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
            $query = SeoStaticPageOwner::query()->where('key', $key);
            if ($lock) $query->lockForUpdate();
            return $query->firstOrFail();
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
            if ($owner instanceof SeoStaticPageOwner && array_key_exists('og_image_id', $data)) {
                throw ValidationException::withMessages(['og_image_id' => 'از مسیر بارگذاری تصویر صفحه ثابت استفاده کنید.']);
            }
            if (isset($data['og_image_id'])) {
                $media = Media::query()->whereKey($data['og_image_id'])->first();
                if (! $owner instanceof Model || ! $media || $media->model_type !== $owner->getMorphClass()
                    || (string) $media->model_id !== (string) $owner->getKey()
                    || ($owner instanceof SeoStaticPageOwner && $media->collection_name !== 'seo_og')
                    || ! in_array($media->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    throw ValidationException::withMessages(['og_image_id' => 'تصویر باید متعلق به همین مورد و از نوع تصویری مجاز باشد.']);
                }
            }
            SeoMetadata::query()->updateOrCreate(['owner_type' => $type, 'owner_key' => $key], $data);
        }, 3);
        return $this->read($type, $key);
    }

    public function replaceStaticImage(string $key, \Illuminate\Http\UploadedFile $file): void
    {
        $details = \App\Rules\ValidMediaUpload::inspect($file);
        abort_if($details === null || $details['type'] !== 'image', 422);
        $created = null;
        $old = null;
        try {
            DB::transaction(function () use ($key, $file, $details, &$created, &$old): void {
                $owner = $this->owner('static_page', $key, true);
                $metadata = SeoMetadata::query()->firstOrCreate(['owner_type' => 'static_page', 'owner_key' => $key]);
                $old = $metadata->ogImage;
                if ($old && ((string) $old->model_id !== (string) $owner->getKey() || $old->model_type !== $owner->getMorphClass() || $old->collection_name !== 'seo_og')) $old = null;
                $created = $owner->addMedia($file)->usingFileName(\Illuminate\Support\Str::uuid().'.'.$details['extension'])->toMediaCollection('seo_og', 'public');
                $metadata->update(['og_image_id' => $created->id]);
            }, 1);
        } catch (\Throwable $exception) {
            if ($created) {
                try { $created->delete(); } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
            }
            throw $exception;
        }
        if ($old && $old->model_type === (new SeoStaticPageOwner)->getMorphClass()
            && $old->collection_name === 'seo_og') {
            try { $old->delete(); } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
    }

    public function deleteStaticImage(string $key): void
    {
        $old = null;
        DB::transaction(function () use ($key, &$old): void {
            $owner = $this->owner('static_page', $key, true);
            $metadata = SeoMetadata::query()->where('owner_type', 'static_page')->where('owner_key', $key)->first();
            if (! $metadata) return;
            $old = $metadata->ogImage;
            $metadata->update(['og_image_id' => null]);
            if ($old && ((string) $old->model_id !== (string) $owner->getKey() || $old->model_type !== $owner->getMorphClass() || $old->collection_name !== 'seo_og')) $old = null;
        }, 3);
        if ($old) {
            try { $old->delete(); } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
    }

    public function delete(string $type, string $key): void
    {
        $ownedImage = null;
        DB::transaction(function () use ($type, $key, &$ownedImage): void {
            $owner = $this->owner($type, $key, true);
            $metadata = SeoMetadata::query()->where('owner_type', $type)->where('owner_key', $key)->first();
            if (! $metadata) return;
            $image = $metadata->ogImage;
            if ($owner instanceof SeoStaticPageOwner && $image && $image->model_type === $owner->getMorphClass()
                && (string) $image->model_id === (string) $owner->getKey() && $image->collection_name === 'seo_og') {
                $ownedImage = $image;
            }
            $metadata->delete();
        }, 3);
        if ($ownedImage) {
            try { $ownedImage->delete(); } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
    }
}
