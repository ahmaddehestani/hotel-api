<?php

namespace App\Http\Requests;

class AttractionHotelReplaceRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'attractions' => ['required', 'array', 'max:100'],
            'attractions.*.attraction_id' => ['required', 'integer', 'distinct', 'exists:attractions,id'],
            'attractions.*.distance_meters' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
