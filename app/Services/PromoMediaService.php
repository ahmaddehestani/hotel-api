<?php

namespace App\Services;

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
        $new = null;
        $old = collect();
        try {
            DB::transaction(function () use ($owner, $collection, $file, $atomicReplacement, &$new, &$old): void {
                $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
                $expected = $owner instanceof StoryItem ? $owner->media_type->value : 'image';
                $image = $expected === 'image' ? ValidMediaUpload::inspect($file) : null;
                $valid = $expected === 'image' ? ($image !== null && $image['type'] === 'image') : ValidStoryVideo::inspect($file);
                if (! $valid) throw ValidationException::withMessages(['file' => 'The uploaded file does not match the permitted media type.']);
                $extension = $image['extension'] ?? strtolower($file->getClientOriginalExtension());
                $old = $owner->media()->where('collection_name', $collection)->get();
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

    public function delete(Model $owner, string $collection): void
    {
        $old = collect();
        DB::transaction(function () use ($owner, $collection, &$old): void {
            $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
            $old = $owner->media()->where('collection_name', $collection)->get();
            if ($old->isNotEmpty()) DB::table('media')->whereIn('id', $old->modelKeys())->delete();
        }, 1);
        foreach ($old as $media) {
            try { app(\Spatie\MediaLibrary\MediaCollections\Filesystem::class)->removeAllFiles($media); }
            catch (\Throwable $cleanupFailure) { report($cleanupFailure); }
        }
    }
}
