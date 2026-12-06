<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromoScheduleService
{
    public function update(Model $owner, array $data): Model
    {
        return DB::transaction(function () use ($owner, $data): Model {
            $owner = $owner->newQuery()->lockForUpdate()->findOrFail($owner->getKey());
            $start = array_key_exists('starts_at', $data) ? $data['starts_at'] : $owner->starts_at;
            $end = array_key_exists('ends_at', $data) ? $data['ends_at'] : $owner->ends_at;
            if ($start && $end && CarbonImmutable::parse($end)->lessThanOrEqualTo(CarbonImmutable::parse($start))) {
                throw ValidationException::withMessages(['ends_at' => 'The end time must be after the start time.']);
            }
            $owner->update($data);
            return $owner->refresh();
        }, 3);
    }
}
