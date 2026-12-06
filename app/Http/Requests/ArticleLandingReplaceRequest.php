<?php

namespace App\Http\Requests;

class ArticleLandingReplaceRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['landing_ids' => ['required', 'array', 'max:100'], 'landing_ids.*' => ['required', 'integer', 'distinct', 'exists:landings,id']];
    }
}
