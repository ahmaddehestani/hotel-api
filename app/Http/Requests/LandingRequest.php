<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class LandingRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $landing = $this->route('landing');
        $landingId = $this->routeValue('landing');

        return [
            'landing_category_id' => [...$this->requiredForCreate(), 'integer', 'exists:landing_categories,id'],
            'title' => [...$this->requiredForCreate(), 'string', 'max:200'],
            'slug' => [
                ...$this->requiredForCreate(),
                'string',
                'max:200',
                'regex:/^[\pL\pN]+(?:-[\pL\pN]+)*$/u',
                Rule::unique('landings', 'slug')->ignore($landingId),
                Rule::unique('landing_slug_histories', 'slug'),
            ],
            'excerpt' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'content' => [...$this->requiredForCreate(), 'string', 'max:100000'],
            'is_active' => ['sometimes', 'boolean'],
            'published_at' => ['sometimes', 'nullable', 'string', 'regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?(?:Z|[+-]\d{2}:\d{2})$/', 'date'],
            'is_featured_homepage' => ['sometimes', 'boolean'],
            'homepage_sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
