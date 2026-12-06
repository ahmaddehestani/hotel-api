<?php

namespace App\Support;

final class CorsOriginPolicy
{
    /**
     * @return list<string>
     */
    public static function allowedOrigins(?string $configured, bool $production): array
    {
        $origins = [];

        foreach (explode(',', $configured ?? '') as $origin) {
            $origin = trim($origin);

            if ($origin === '' || $origin === '*' || str_contains($origin, '*')) {
                continue;
            }

            $parts = parse_url($origin);
            $scheme = strtolower($parts['scheme'] ?? '');
            $host = strtolower($parts['host'] ?? '');
            $port = $parts['port'] ?? null;

            if (! is_array($parts)
                || ! in_array($scheme, ['http', 'https'], true)
                || $host === ''
                || isset($parts['user'])
                || isset($parts['pass'])
                || isset($parts['query'])
                || isset($parts['fragment'])
                || (isset($parts['path']) && $parts['path'] !== '')
                || ($port !== null && ($port < 1 || $port > 65535))
                || ! self::validHost($host)) {
                continue;
            }

            $normalized = $scheme.'://'.$host;

            if ($port !== null) {
                $normalized .= ':'.$port;
            }

            $origins[] = $normalized;
        }

        $origins = array_values(array_unique($origins));

        if ($origins !== []) {
            return $origins;
        }

        return $production ? [] : ['*'];
    }

    private static function validHost(string $host): bool
    {
        $ip = trim($host, '[]');

        if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
            return true;
        }

        return preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\.(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?))*\.?$/i', $host) === 1;
    }
}
