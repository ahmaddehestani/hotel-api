<?php

namespace App\Models\Concerns;

use App\Enums\FaqScope;
use App\Models\CustomFaq;
use App\Models\FaqAssignment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasFaqs
{
    public function faqAssignments(): HasMany
    {
        return $this->hasMany(FaqAssignment::class, 'owner_id')
            ->where('owner_type', FaqScope::forOwner(static::class)->value);
    }

    public function customFaqs(): HasMany
    {
        return $this->hasMany(CustomFaq::class, 'owner_id')
            ->where('owner_type', FaqScope::forOwner(static::class)->value);
    }

    protected static function bootHasFaqs(): void
    {
        static::deleting(function (Model $owner): void {
            $owner->faqAssignments()->delete();
            $owner->customFaqs()->delete();
        });
    }
}
