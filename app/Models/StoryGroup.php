<?php

namespace App\Models;

use App\Models\Concerns\HasDisplayWindow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class StoryGroup extends Model implements HasMedia
{
    use HasDisplayWindow, InteractsWithMedia;

    protected $fillable = ['title', 'sort_order', 'is_active', 'starts_at', 'ends_at'];
    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer', 'starts_at' => 'immutable_datetime', 'ends_at' => 'immutable_datetime'];

    public function items(): HasMany
    {
        return $this->hasMany(StoryItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'story_cover')->orderByDesc('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('story_cover')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}
