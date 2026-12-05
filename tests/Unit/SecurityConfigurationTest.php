<?php

namespace Tests\Unit;

use App\Support\CorsOriginPolicy;
use App\Support\SanctumTokenExpiration;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SecurityConfigurationTest extends TestCase
{
    #[DataProvider('invalidExpirations')]
    public function test_invalid_sanctum_expiration_uses_thirty_day_default(mixed $value): void
    {
        $this->assertSame(SanctumTokenExpiration::DEFAULT_MINUTES, SanctumTokenExpiration::minutes($value));
    }

    public static function invalidExpirations(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'zero' => [0],
            'negative integer' => [-1],
            'negative string' => ['-5'],
            'nonnumeric' => ['forever'],
            'overflow' => ['999999999999999999999999999999999'],
        ];
    }

    public function test_positive_sanctum_expiration_is_preserved(): void
    {
        $this->assertSame(60, SanctumTokenExpiration::minutes(60));
        $this->assertSame(1440, SanctumTokenExpiration::minutes('1440'));
    }

    public function test_empty_production_cors_allowlist_fails_closed(): void
    {
        $this->assertSame([], CorsOriginPolicy::allowedOrigins('', true));
    }

    public function test_non_production_cors_falls_back_to_wildcard(): void
    {
        $this->assertSame(['*'], CorsOriginPolicy::allowedOrigins('', false));
    }

    public function test_cors_allowlist_rejects_wildcards_and_invalid_origins(): void
    {
        $this->assertSame(
            ['https://admin.example.com'],
            CorsOriginPolicy::allowedOrigins('*, https://admin.example.com/path, https://bad host, javascript:alert(1), https://ADMIN.EXAMPLE.COM', true),
        );
    }

    public function test_cors_allowlist_normalizes_origins_and_ports(): void
    {
        $this->assertSame(
            ['https://admin.example.com:8443', 'http://localhost:3000'],
            CorsOriginPolicy::allowedOrigins('HTTPS://ADMIN.EXAMPLE.COM:8443,http://localhost:3000', true),
        );
    }
}
