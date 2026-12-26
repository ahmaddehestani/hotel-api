<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\StoryItem;
use App\Rules\ValidMediaUpload;
use App\Rules\ValidStoryVideo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PromoMediaService
{
    public function replace(Model $owner, string $collection, UploadedFile $file, bool $atomicReplacement = false): Media
    {
        return $this->replaceMedia($owner, $collection, $file, $atomicReplacement);
    }

    public function replaceHotelIntroVideo(Hotel $hotel, UploadedFile $file): Media
    {
        return $this->replaceMedia(
            $hotel, 'intro_video', $file, atomicReplacement: true,
            clearCollections: ['intro_video_poster'], legacyType: 'video'
        );
    }

    public function replaceHotelIntroPoster(Hotel $hotel, UploadedFile $file): Media
    {
        return $this->replaceMedia(
            $hotel, 'intro_video_poster', $file, atomicReplacement: true,
            requiredCollection: 'intro_video'
        );
    }

    private function replaceMedia(
        Model $owner,
        string $collection,
        UploadedFile $file,
        bool $atomicReplacement = false,
        array $clearCollections = [],
        ?string $requiredCollection = null,
        ?string $legacyType = null
    ): Media {
        $new = null;
        $old = collect();
        try {
            DB::transaction(function () use ($owner, $collection, $file, $atomicReplacement, $clearCollections, $requiredCollection, $legacyType, &$new, &$old): void {
                $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());

                // Read the prerequisite after acquiring the same hotel lock used by video
                // replacement and deletion, not from a possibly stale route-bound model.
                if ($requiredCollection !== null && ! $owner->media()->where('collection_name', $requiredCollection)->exists()) {
                    throw ValidationException::withMessages(['file' => 'An intro video must be uploaded before uploading its poster.']);
                }

                $expected = $legacyType ?? ($owner instanceof StoryItem ? $owner->media_type->value : 'image');
                $details = ($expected === 'image' || $legacyType !== null) ? ValidMediaUpload::inspect($file) : null;
                $valid = ($expected === 'image' || $legacyType !== null)
                    ? ($details !== null && $details['type'] === $expected)
                    : ValidStoryVideo::inspect($file);
                if (! $valid) throw ValidationException::withMessages(['file' => 'The uploaded file does not match the permitted media type.']);
                $extension = $details['extension'] ?? strtolower($file->getClientOriginalExtension());
                $old = $owner->media()->whereIn('collection_name', [$collection, ...$clearCollections])->get();
                try {
                    $new = $owner->addMedia($file)->usingFileName(Str::uuid().'.'.$extension)->toMediaCollection($collection, 'public');
                } catch (\Throwable $uploadFailure) {
                    $added = $owner->media()->where('collection_name', $collection)->whereNotIn('id', $old->modelKeys())->get();
                    foreach ($added as $media) {
                        try { app(\Spatie\MediaLibrary\MediaCollections\Filesystem::class)->removeAllFiles($media); }
                        catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
                    }
                    throw $uploadFailure;
                }

                // For opt-in collections, detach old rows before releasing the owner lock.
                // Keep physical files intact until the transaction has committed.
                if ($atomicReplacement && $old->isNotEmpty()) {
                    DB::table('media')->whereIn('id', $old->modelKeys())->delete();
                }
            }, 1);
        } catch (\Throwable $error) {
            if ($new) {
                try {
                    if ($atomicReplacement) {
                        app(\Spatie\MediaLibrary\MediaCollections\Filesystem::class)->removeAllFiles($new);
                    } else {
                        $new->delete();
                    }
                } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
            }
            throw $error;
        }
        foreach ($old as $media) {
            try {
                if ($atomicReplacement) {
                    app(\Spatie\MediaLibrary\MediaCollections\Filesystem::class)->removeAllFiles($media);
                } else {
                    $media->delete();
                }
            } catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
        return $new;
    }

    public function deleteHotelIntroVideo(Hotel $hotel): void
    {
        $this->deleteCollections($hotel, ['intro_video', 'intro_video_poster']);
    }

    public function delete(Model $owner, string $collection): void
    {
        $this->deleteCollections($owner, [$collection]);
    }

    private function deleteCollections(Model $owner, array $collections): void
    {
        $old = collect();
        DB::transaction(function () use ($owner, $collections, &$old): void {
            $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
            $old = $owner->media()->whereIn('collection_name', $collections)->get();
            if ($old->isNotEmpty()) DB::table('media')->whereIn('id', $old->modelKeys())->delete();
        }, 1);
        foreach ($old as $media) {
            try { app(\Spatie\MediaLibrary\MediaCollections\Filesystem::class)->removeAllFiles($media); }
            catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
    }
}
