<?php

namespace App\Http\Requests\Concerns;

use Carbon\CarbonImmutable;
use Illuminate\Validation\Validator;

trait ValidatesDisplayWindow
{
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->has('starts_at') || $validator->errors()->has('ends_at')) return;
            $owner = $this->route('banner') ?? $this->route('story_group');
            $start = $this->exists('starts_at') ? $this->input('starts_at') : $owner?->starts_at;
            $end = $this->exists('ends_at') ? $this->input('ends_at') : $owner?->ends_at;
            if ($start && $end && CarbonImmutable::parse($end)->lessThanOrEqualTo(CarbonImmutable::parse($start))) {
                $validator->errors()->add('ends_at', 'The end time must be after the start time.');
            }
        }];
    }
}
