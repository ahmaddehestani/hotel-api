<?php

namespace App\Http\Requests;

class ReplaceFaqBankItemsRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faq_bank_item_ids' => ['required', 'array'],
            'faq_bank_item_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ];
    }
}
