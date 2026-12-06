<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));

        if (filter_var(getenv('HOTEL_API_USE_MARIADB_TEST_DB') ?: false, FILTER_VALIDATE_BOOL)) {
            $app['config']->set('database.default', 'mysql');
            $app['config']->set('database.connections.mysql.database', 'hotel_api_phase19_test');
            $app['config']->set('cache.default', 'array');
        }

        return $app;
    }
}
