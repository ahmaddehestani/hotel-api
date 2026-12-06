<?php

$operationIds = [
    'api_v1_provinces_cities_index_get',
    'api_v1_hotel_types_index_get',
    'api_v1_admin_provinces_index_get',
    'api_v1_admin_hotel_types_index_get',
    'api_v1_admin_attraction_categories_index_get',
    'api_v1_admin_hotels_rooms_index_get',
    'api_v1_admin_hotels_rooms_meal_plans_index_get',
    'api_v1_admin_contact_messages_index_get',
];

$queryParams = "new OA\\Parameter(name: 'q', in: 'query', required: false, schema: new OA\\Schema(type: 'string', maxLength: 150)), new OA\\Parameter(name: 'page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1)), new OA\\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1, maximum: 100))";
$queryParamsMinimal = "new OA\\Parameter(name: 'page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1)), new OA\\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1, maximum: 100))";

$root = __DIR__.'/../../../app/OpenApi';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$changed = 0;

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }

    $lines = file($file->getPathname());
    $fileChanged = false;

    foreach ($lines as $i => $line) {
        $matched = false;
        foreach ($operationIds as $operationId) {
            if (str_contains($line, "operationId: '{$operationId}'")) {
                $matched = true;
                break;
            }
        }

        if (! $matched || str_contains($line, "name: 'page'")) {
            continue;
        }

        $useQ = ! str_contains($line, 'api_v1_admin_hotels_rooms_') && ! str_contains($line, 'api_v1_admin_contact_messages_');
        $params = $useQ ? $queryParams : $queryParamsMinimal;

        if (str_contains($line, 'parameters: [')) {
            $lines[$i] = str_replace('], responses:', ", {$params}], responses:", $line);
        } else {
            $lines[$i] = str_replace(', responses:', ", parameters: [{$params}], responses:", $line);
        }

        $fileChanged = true;
        $changed++;
    }

    if ($fileChanged) {
        file_put_contents($file->getPathname(), implode('', $lines));
        echo 'updated '.basename($file->getPathname()).PHP_EOL;
    }
}

echo "operations updated: {$changed}\n";