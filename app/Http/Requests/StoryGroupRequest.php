<?php

namespace App\Http\Requests;

class StoryGroupRequest extends ApiFormRequest
{
    use \App\Http\Requests\Concerns\ValidatesDisplayWindow;

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => [...$this->requiredForCreate(), 'string', 'max:200'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['sometimes', 'boolean'],
            'starts_at' => ['sometimes', 'nullable', 'date'],
            'ends_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
