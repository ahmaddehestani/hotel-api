<?php

namespace App\Http\Requests;

class StoreContactMessageRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'mobile' => ['required', 'string', 'max:32', 'regex:/^\\+?[0-9]{7,20}$/'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
        ];
    }
}
