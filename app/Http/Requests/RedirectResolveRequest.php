<?php

namespace App\Http\Requests;

class RedirectResolveRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['path' => ['required', 'string', 'max:220']]; }
}
