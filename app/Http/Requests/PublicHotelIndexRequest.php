<?php

namespace App\Http\Requests;

use App\Enums\MealPlanType;
use Illuminate\Validation\Rule;
use Carbon\CarbonImmutable;

class PublicHotelIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'hotel_type_id' => ['sometimes', 'integer', Rule::exists('hotel_types', 'id')->where('is_active', true)],
            'is_hunt' => ['sometimes', 'boolean'],
            'meal_plan' => ['sometimes', 'string', Rule::enum(MealPlanType::class)],
            'star_rating' => ['sometimes', 'integer', 'between:1,5'],
            'min_price' => ['sometimes', 'integer', 'min:0', 'max:9000000000000000'],
            'max_price' => ['sometimes', 'integer', 'min:0', 'max:9000000000000000'],
            'check_in' => ['required_with:check_out', 'date_format:Y-m-d'],
            'check_out' => ['required_with:check_in', 'date_format:Y-m-d', 'after:check_in'],
            'sort_by' => ['sometimes', 'in:price_asc,price_desc'],
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($this->input('min_price') !== null && $this->input('max_price') !== null && (int) $this->input('min_price') > (int) $this->input('max_price')) {
                $validator->errors()->add('max_price', 'حداکثر قیمت باید بزرگ‌تر یا مساوی حداقل قیمت باشد.');
            }
            if ($this->input('check_in') && $this->input('check_out') && ! $validator->errors()->has('check_in') && ! $validator->errors()->has('check_out')) {
                $start = CarbonImmutable::createFromFormat('!Y-m-d', $this->input('check_in'), 'Asia/Tehran');
                $end = CarbonImmutable::createFromFormat('!Y-m-d', $this->input('check_out'), 'Asia/Tehran');
                if ($start->toDateString() < CarbonImmutable::today('Asia/Tehran')->toDateString()) $validator->errors()->add('check_in', 'تاریخ ورود نمی‌تواند در گذشته باشد.');
                if ((int) $start->diffInDays($end) > 60) $validator->errors()->add('check_out', 'مدت اقامت نمی‌تواند بیش از ۶۰ شب باشد.');
            }
        });
    }
}
