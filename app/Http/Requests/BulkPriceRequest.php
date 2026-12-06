<?php

namespace App\Http\Requests;

class BulkPriceRequest extends DailyPriceRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
            'weekdays' => ['sometimes', 'array', 'min:1', 'max:7'],
            'weekdays.*' => ['required', 'integer', 'between:1,7', 'distinct'],
        ]);
    }
}
