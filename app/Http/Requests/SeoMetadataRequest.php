<?php

namespace App\Http\Requests;

use Closure;

class SeoMetadataRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $plainText = static function (string $attribute, mixed $value, Closure $fail): void {
            if (is_string($value) && ($value !== strip_tags($value) || preg_match('/[<>]/u', $value))) {
                $fail('The field must contain plain text.');
            }
        };
        $url = static function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null) return;
            $parts = is_string($value) ? parse_url($value) : false;
            if (! is_array($parts) || ! filter_var($value, FILTER_VALIDATE_URL)
                || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
                || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])) {
                $fail('The canonical URL must be a valid HTTP or HTTPS URL without credentials or fragment.');
            }
        };
        return [
            'meta_title' => ['sometimes', 'nullable', 'string', 'max:255', $plainText],
            'meta_description' => ['sometimes', 'nullable', 'string', 'max:2000', $plainText],
            'canonical_url' => ['sometimes', 'nullable', 'string', 'max:2048', $url],
            'is_indexable' => ['sometimes', 'nullable', 'boolean'],
            'is_followable' => ['sometimes', 'nullable', 'boolean'],
            'og_title' => ['sometimes', 'nullable', 'string', 'max:255', $plainText],
            'og_description' => ['sometimes', 'nullable', 'string', 'max:2000', $plainText],
            'og_image_id' => ['sometimes', 'nullable', 'integer', 'exists:media,id'],
        ];
    }
}
