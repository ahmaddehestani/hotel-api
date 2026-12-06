<?php

require __DIR__.'/../../../vendor/autoload.php';

$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$temp = sys_get_temp_dir().'/hotel-openapi-page-'.uniqid();
config([
    'l5-swagger.defaults.paths.docs' => $temp,
    'l5-swagger.defaults.generate_always' => true,
]);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create('/docs', 'GET'));
$spec = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

$missing = [];

foreach ($spec['paths'] as $path => $pathItem) {
    foreach ($pathItem as $method => $operation) {
        if (! is_array($operation)) {
            continue;
        }

        $success = $operation['responses']['200']['content']['application/json']['schema']['$ref'] ?? null;
        if ($success === null || ! str_contains($success, 'ApiPaginated')) {
            continue;
        }

        $queryNames = array_column(
            array_filter($operation['parameters'] ?? [], fn (array $p): bool => ($p['in'] ?? '') === 'query'),
            'name'
        );

        if (! in_array('page', $queryNames, true)) {
            $missing[] = $operation['operationId'] ?? ($method.' '.$path);
        }
    }
}

echo implode(PHP_EOL, $missing).PHP_EOL;
echo 'count: '.count($missing).PHP_EOL;