<?php

namespace App\Http\Requests;

class DailyPriceRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if ($this->route('date') !== null) $this->merge(['date' => $this->route('date')]);
    }

    public function rules(): array
    {
        return [
            'date' => ['sometimes', 'date_format:Y-m-d'],
            'original_price' => ['sometimes', 'required', 'integer', 'min:0', 'max:9000000000000000'],
            'final_price' => ['sometimes', 'required', 'integer', 'min:0', 'max:9000000000000000'],
            'extra_person_price' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:9000000000000000'],
            'child_prices' => ['sometimes', 'array', 'max:32'],
            'child_prices.*.age_range_id' => ['required', 'integer', 'distinct', 'exists:hotel_child_age_ranges,id'],
            'child_prices.*.price' => ['required', 'integer', 'min:0', 'max:9000000000000000'],
        ];
    }
}
