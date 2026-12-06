<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ArticleCategoryRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->routeValue('article_category');
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:200', 'regex:/^[\pL\pN]+(?:-[\pL\pN]+)*$/u', Rule::unique('article_categories', 'slug')->ignore($id)],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
