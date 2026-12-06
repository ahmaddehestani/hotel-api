<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AttractionRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        $id = $this->routeValue('attraction');
        return [
            'attraction_category_id' => [...$this->requiredForCreate(), 'integer', 'exists:attraction_categories,id'],
            'city_id' => [...$this->requiredForCreate(), 'integer', Rule::exists('cities', 'id')->whereNotNull('province_id')],
            'province_id' => ['prohibited'],
            'name' => [...$this->requiredForCreate(), 'string', 'max:200'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:200', 'regex:/^[\pL\pN]+(?:-[\pL\pN]+)*$/u', Rule::unique('attractions', 'slug')->ignore($id), Rule::unique('attraction_slug_histories', 'slug')],
            'excerpt' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'content' => ['sometimes', 'nullable', 'string', 'max:200000'],
            'address' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'is_active' => ['sometimes', 'boolean'],
            'published_at' => ['sometimes', 'nullable', 'string', 'regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?(?:Z|[+-]\d{2}:\d{2})$/', 'date'],
        ];
    }
}
