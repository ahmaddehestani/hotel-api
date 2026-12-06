<?php

require __DIR__.'/../../../vendor/autoload.php';
$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$dir = storage_path('framework/cache/oa-compare-'.uniqid());
mkdir($dir);
config([
    'l5-swagger.defaults.paths.docs' => $dir,
    'l5-swagger.defaults.paths.docs_json' => 'api-docs.json',
    'l5-swagger.defaults.generate_always' => true,
]);
Illuminate\Support\Facades\Artisan::call('l5-swagger:generate');
$spec = json_decode(file_get_contents($dir.'/api-docs.json'), true);

$expected = [];
foreach (app('router')->getRoutes()->getRoutes() as $route) {
    if (! str_starts_with((string) $route->getName(), 'api.v1.')) {
        continue;
    }
    foreach ($route->methods() as $method) {
        $method = strtolower($method);
        if (! in_array($method, ['get', 'head', 'post', 'put', 'patch', 'delete', 'options', 'trace'], true)) {
            continue;
        }
        $expected[] = $method.'/'.$route->uri();
    }
}
$actual = [];
foreach ($spec['paths'] as $path => $item) {
    foreach ($item as $method => $operation) {
        if (isset($operation['operationId']) && str_starts_with($operation['operationId'], 'api_v1_')) {
            $actual[] = strtolower($method).$path; // path is e.g. /api/v1/cities
        }
    }
}
sort($expected);
sort($actual);
echo "expected: ".count($expected)."\nactual: ".count($actual)."\n";
echo "missing in openapi:\n".implode("\n", array_diff($expected, $actual))."\n";
echo "extra in openapi:\n".implode("\n", array_diff($actual, $expected))."\n";
echo 'AdminUserCreateRequest: '.(isset($spec['components']['schemas']['AdminUserCreateRequest']) ? 'yes' : 'no')."\n";