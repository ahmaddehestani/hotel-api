<?php

namespace App\Http\Requests;

class LandingHotelReplaceRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hotel_ids' => ['required', 'array', 'max:100'],
            'hotel_ids.*' => ['required', 'integer', 'distinct', 'exists:hotels,id'],
        ];
    }
}
