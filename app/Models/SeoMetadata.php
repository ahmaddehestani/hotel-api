<?php

namespace App\Models;

use App\Enums\SeoOwnerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $fillable = [
        'owner_type', 'owner_key', 'meta_title', 'meta_description', 'canonical_url',
        'is_indexable', 'is_followable', 'og_title', 'og_description', 'og_image_id',
    ];

    protected $casts = [
        'owner_type' => SeoOwnerType::class,
        'is_indexable' => 'boolean',
        'is_followable' => 'boolean',
    ];

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }
}
