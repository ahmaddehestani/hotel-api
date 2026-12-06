<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SiteSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['site_name', 'phone', 'email', 'address', 'working_hours', 'social_links', 'footer_text', 'copyright', 'frontend_url'];
    protected $casts = ['social_links' => 'array'];

    public function registerMediaCollections(): void
    {
        foreach (['logo', 'favicon'] as $collection) {
            $this->addMediaCollection($collection)->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
        }
    }
}
