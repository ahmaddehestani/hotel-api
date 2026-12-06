<?php

$operationIds = [
    'api_v1_provinces_cities_index_get',
    'api_v1_hotel_types_index_get',
    'api_v1_admin_provinces_index_get',
    'api_v1_admin_hotel_types_index_get',
    'api_v1_admin_faq_bank_items_index_get',
    'api_v1_admin_contact_messages_index_get',
];

$response422 = "new OA\\Response(response: '422', description: 'Validation error.', content: [new OA\\MediaType(mediaType: 'application/json', schema: new OA\\Schema(ref: '#/components/schemas/ApiValidationError'))]), ";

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
        $match = false;
        foreach ($operationIds as $operationId) {
            if (str_contains($line, "operationId: '{$operationId}'")) {
                $match = true;
                break;
            }
        }

        if (! $match || str_contains($line, "response: '422'")) {
            continue;
        }

        $lines[$i] = str_replace(
            "responses: [new OA\\Response(response: '200'",
            "responses: [{$response422}new OA\\Response(response: '200'",
            $line
        );
        $fileChanged = true;
        $changed++;
    }

    if ($fileChanged) {
        file_put_contents($file->getPathname(), implode('', $lines));
        echo 'updated '.basename($file->getPathname()).PHP_EOL;
    }
}

echo "operations updated: {$changed}\n";