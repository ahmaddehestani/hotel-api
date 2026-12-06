<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafePromoLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/[\\x00-\\x20\\x7f\\\\]/', $value)) {
            $fail('The link must be a safe internal path or HTTP(S) URL.');
            return;
        }
        $decoded = rawurldecode($value);
        if (preg_match('/[\\x00-\\x20\\x7f\\\\]/', $decoded) || str_contains($decoded, '%')) {
            $fail('The link must not contain unsafe encoded characters.');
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
        $fail('The link must be a safe internal path or HTTP(S) URL.');
    }
}
