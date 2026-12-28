<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafePromoLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/[\\x00-\\x20\\x7f\\\\]/', $value)) {
            $fail('پیوند باید مسیر داخلی امن یا نشانی اینترنتی معتبر باشد.');
            return;
        }
        $decoded = rawurldecode($value);
        if (preg_match('/[\\x00-\\x20\\x7f\\\\]/', $decoded) || str_contains($decoded, '%')) {
            $fail('پیوند نباید شامل نویسه‌های رمزگذاری‌شده ناامن باشد.');
            return;
        }
        if (str_starts_with($value, '/') && ! str_starts_with($value, '//')) {
            $parts = parse_url($decoded);
            if (is_array($parts) && ! isset($parts['host']) && ! isset($parts['scheme'])
                && ! str_starts_with($decoded, '//') && ! preg_match('~(?:^|/)\\.{1,2}(?:/|$)~', $parts['path'] ?? '')) return;
        }
        $parts = parse_url($value);
        if (is_array($parts) && filter_var($value, FILTER_VALIDATE_URL)
            && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && ! empty($parts['host']) && ! isset($parts['user']) && ! isset($parts['pass'])) return;
        $fail('پیوند باید مسیر داخلی امن یا نشانی اینترنتی معتبر باشد.');
    }
}
