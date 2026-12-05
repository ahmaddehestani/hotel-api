<?php

use App\Support\CorsOriginPolicy;

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => CorsOriginPolicy::allowedOrigins(
        env('CORS_ALLOWED_ORIGINS', ''),
        app()->environment('production'),
    ),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Accept', 'Authorization', 'Content-Type', 'X-Requested-With'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
