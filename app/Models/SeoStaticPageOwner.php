<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SeoStaticPageOwner extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'seo_static_pages';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('seo_og')->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }
}
