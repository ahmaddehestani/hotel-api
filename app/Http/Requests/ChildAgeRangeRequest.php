<?php

namespace App\Http\Requests;

class ChildAgeRangeRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'min_age' => [$this->isMethod('POST') ? 'required' : 'sometimes', 'integer', 'min:0', 'max:65535'],
            'max_age' => [$this->isMethod('POST') ? 'required' : 'sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
