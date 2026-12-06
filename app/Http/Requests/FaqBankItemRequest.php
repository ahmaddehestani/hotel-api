<?php

namespace App\Http\Requests;

class FaqBankItemRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'question' => [$required, 'string', 'max:2000', 'not_regex:/<[^>]*>/u'],
            'answer' => [$required, 'string', 'max:20000', 'not_regex:/<[^>]*>/u'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
