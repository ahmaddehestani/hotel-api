<?php

namespace App\Models;

use App\Enums\StoryMediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StoryItem extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['story_group_id', 'media_type', 'link_url', 'sort_order', 'duration_seconds'];
    protected $casts = ['media_type' => StoryMediaType::class, 'sort_order' => 'integer', 'duration_seconds' => 'integer'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(StoryGroup::class, 'story_group_id');
    }

    public function storyMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'story_media')->orderByDesc('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('story_media')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'application/mp4', 'video/webm']);
    }
}
