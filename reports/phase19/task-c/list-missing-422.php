<?php

require __DIR__.'/../../../vendor/autoload.php';

$app = require __DIR__.'/../../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$temp = sys_get_temp_dir().'/hotel-openapi-422-'.uniqid();
config([
    'l5-swagger.defaults.paths.docs' => $temp,
    'l5-swagger.defaults.generate_always' => true,
]);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create('/docs', 'GET'));
$spec = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

$validatedNames = [
    'q', 'per_page', 'status', 'rating', 'mobile', 'date_from', 'date_to', 'is_hunt', 'is_active', 'is_published',
    'city_id', 'hotel_type_id', 'meal_plan', 'category_id', 'star_rating', 'min_price', 'max_price', 'check_in', 'check_out', 'sort_by', 'from', 'to',
    'is_featured_homepage', 'is_featured_blog',
];

$missing = [];

foreach ($spec['paths'] as $pathItem) {
    foreach ($pathItem as $operation) {
        if (! is_array($operation)) {
            continue;
        }

        $validated = array_filter(
            $operation['parameters'] ?? [],
            fn (array $p): bool => ($p['in'] ?? '') === 'query' && in_array($p['name'] ?? '', $validatedNames, true)
        );

        if ($validated === [] && ! isset($operation['requestBody'])) {
            continue;
        }

        if (! array_key_exists('422', $operation['responses'] ?? [])) {
            $missing[] = $operation['operationId'] ?? 'unknown';
        }
    }
}

echo implode(PHP_EOL, array_unique($missing)).PHP_EOL;
echo 'count: '.count(array_unique($missing)).PHP_EOL;