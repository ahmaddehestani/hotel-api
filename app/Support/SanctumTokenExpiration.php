<?php

namespace App\Support;

final class SanctumTokenExpiration
{
    public const DEFAULT_MINUTES = 43200;

    public static function minutes(mixed $value): int
    {
        if (is_int($value) && $value > 0) {
            return $value;
        }

        if (is_string($value) && preg_match('/^[1-9][0-9]*$/', $value) === 1) {
            $minutes = filter_var($value, FILTER_VALIDATE_INT);

            if ($minutes !== false && $minutes > 0) {
                return $minutes;
            }
        }

        return self::DEFAULT_MINUTES;
    }
}
