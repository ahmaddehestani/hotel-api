<?php

namespace App\Models;

use App\Models\Concerns\HasFaqs;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Province extends Model implements HasMedia
{
    use HasFactory, HasFaqs, InteractsWithMedia;

    use \App\Models\Concerns\HasSeoMetadata;

    public function seoOwnerType(): string
    {
        return 'province';
    }

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
    }
}
