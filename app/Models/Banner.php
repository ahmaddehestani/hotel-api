<?php

namespace App\Models;

use App\Enums\BannerPlacement;
use App\Models\Concerns\HasDisplayWindow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Banner extends Model implements HasMedia
{
    use HasDisplayWindow, InteractsWithMedia;

    protected $fillable = ['title', 'placement', 'link_url', 'sort_order', 'is_active', 'starts_at', 'ends_at'];
    protected $casts = ['placement' => BannerPlacement::class, 'is_active' => 'boolean', 'sort_order' => 'integer', 'starts_at' => 'immutable_datetime', 'ends_at' => 'immutable_datetime'];

    public function imageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'banner_image')->orderByDesc('id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banner_image')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}
