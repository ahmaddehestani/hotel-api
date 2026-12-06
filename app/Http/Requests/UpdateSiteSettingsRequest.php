<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

class UpdateSiteSettingsRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $url = function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null) return;
            $parts = is_string($value) ? parse_url($value) : false;
            if (! is_array($parts) || ! filter_var($value, FILTER_VALIDATE_URL) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
                || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                $fail('The URL must be a valid HTTP(S) URL without credentials.');
            }
        };
        return [
            'site_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:32'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'address' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'working_hours' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'social_links' => ['sometimes', 'nullable', 'array', 'max:30'],
            'social_links.*' => ['required', 'string', 'max:2048', $url],
            'footer_text' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'copyright' => ['sometimes', 'nullable', 'string', 'max:2048'],
            'frontend_url' => ['sometimes', 'nullable', 'string', 'max:2048', $url],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $allowed = array_keys($this->rules());
            foreach (array_keys($this->all()) as $key) {
                if (! in_array($key, $allowed, true)) $validator->errors()->add($key, 'This field is not allowed.');
            }
        });
    }
}
