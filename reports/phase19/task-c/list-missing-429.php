<?php

require __DIR__.'/../../../vendor/autoload.php';

$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$temp = sys_get_temp_dir().'/hotel-openapi-429-'.uniqid();
config([
    'l5-swagger.defaults.paths.docs' => $temp,
    'l5-swagger.defaults.generate_always' => true,
]);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create('/docs', 'GET'));
$spec = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

$missing = [];

foreach ($spec['paths'] as $pathItem) {
    foreach ($pathItem as $operation) {
        if (! is_array($operation) || ! isset($operation['operationId'])) {
            continue;
        }

        if (! str_starts_with($operation['operationId'], 'api_v1_')) {
            continue;
        }

        if (! array_key_exists('429', $operation['responses'] ?? [])) {
            $missing[] = $operation['operationId'];
        }
    }
}

sort($missing);
echo implode(PHP_EOL, $missing).PHP_EOL;
echo 'count: '.count($missing).PHP_EOL;