<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class LandingCategoryRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->routeValue('landing_category');

        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [
                ...$this->requiredForCreate(),
                'string',
                'max:180',
                'regex:/^[\pL\pN]+(?:-[\pL\pN]+)*$/u',
                Rule::unique('landing_categories', 'slug')->ignore($categoryId),
            ],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
