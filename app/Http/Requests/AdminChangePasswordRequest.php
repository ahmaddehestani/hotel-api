<?php

namespace App\Http\Requests;

class AdminChangePasswordRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:12', 'confirmed', function (string $attribute, mixed $value, \Closure $fail): void {
                // Bcrypt must not silently truncate a password past 72 bytes.
                if (is_string($value) && strlen($value) > 72) {
                    $fail('The password must not exceed 72 bytes.');
                }
            }],
            'password_confirmation' => ['required', 'string'],
        ];
    }
}
