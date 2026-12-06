<?php

namespace App\Models\Concerns;

use App\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasSeoMetadata
{
    abstract public function seoOwnerType(): string;

    public function seoMetadata(): HasOne
    {
        return $this->hasOne(SeoMetadata::class, 'owner_key')->where('owner_type', $this->seoOwnerType());
    }

    public static function bootHasSeoMetadata(): void
    {
        static::deleting(function ($owner): void {
            SeoMetadata::query()->where('owner_type', $owner->seoOwnerType())
                ->where('owner_key', (string) $owner->getKey())->delete();
        });
    }
}
