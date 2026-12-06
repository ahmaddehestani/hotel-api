<?php

declare(strict_types=1);

$path = __DIR__.'/final-route-list.json';
$raw = file_get_contents($path) ?: '';
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?: $raw;
$routes = json_decode($raw, true);
if (! is_array($routes)) {
    fwrite(STDERR, "Invalid route JSON\n");
    exit(1);
}

$seen = [];
$dups = [];
foreach ($routes as $route) {
    $key = ($route['method'] ?? '').'|'.($route['uri'] ?? '');
    if (isset($seen[$key])) {
        $dups[$key] = ($dups[$key] ?? 1) + 1;
    } else {
        $seen[$key] = true;
    }
}

echo 'total_routes: '.count($routes).PHP_EOL;
echo 'duplicate_method_uri_keys: '.count($dups).PHP_EOL;