<?php

namespace Tests\Concerns;

use Illuminate\Support\Facades\DB;

trait ConfiguresIsolatedTestDatabase
{
    protected function usesMariaDbTestDatabase(): bool
    {
        return filter_var(
            getenv('HOTEL_API_USE_MARIADB_TEST_DB') ?: ($_ENV['HOTEL_API_USE_MARIADB_TEST_DB'] ?? false),
            FILTER_VALIDATE_BOOL
        );
    }

    protected function configureIsolatedTestDatabaseConnection(): void
    {
        if ($this->usesMariaDbTestDatabase()) {
            $database = config('database.connections.mysql.database');

            $this->assertSame('testing', app()->environment());
            $this->assertSame('mysql', config('database.default'), 'MariaDB test mode must use mysql connection.');
            $this->assertSame('hotel_api_phase19_test', $database, 'MariaDB tests must use hotel_api_phase19_test only.');

            DB::purge('mysql');
            DB::setDefaultConnection('mysql');

            return;
        }

        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'), 'Tests must use isolated SQLite.');
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));

        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
    }

    protected function skipUnlessSqlite(string $message = 'This scenario uses SQLite-specific triggers.'): void
    {
        if ($this->usesMariaDbTestDatabase() || config('database.default') !== 'sqlite') {
            $this->markTestSkipped($message);
        }
    }

    protected function bootstrapProjectDatabaseSchema(): void
    {
        if ($this->usesMariaDbTestDatabase()) {
            $this->artisan('migrate:fresh', ['--force' => true]);

            return;
        }

        $this->createProjectTestSchema();
    }
}