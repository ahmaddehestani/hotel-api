<?php

$path = __DIR__.'/../../../app/OpenApi/ApiDocumentation.php';
$lines = file($path);
$params = "parameters: [new OA\\Parameter(name: 'q', in: 'query', required: false, schema: new OA\\Schema(type: 'string', maxLength: 150)), new OA\\Parameter(name: 'page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1)), new OA\\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\\Schema(type: 'integer', minimum: 1, maximum: 100))], ";
$validation422 = "new OA\\Response(response: '422', description: 'Validation error.', content: [new OA\\MediaType(mediaType: 'application/json', schema: new OA\\Schema(ref: '#/components/schemas/ApiValidationError'))]), ";

foreach ($lines as $i => $line) {
    if (! str_contains($line, "operationId: 'api_v1_provinces_index_")) {
        continue;
    }

    if (! str_contains($line, "name: 'page'")) {
        $line = str_replace("tags: ['Public / Provinces'], responses:", "tags: ['Public / Provinces'], {$params}responses:", $line);
    }

    if (! str_contains($line, "response: '422'")) {
        $line = str_replace('responses: [new OA\\Response(response: \'200\'', "responses: [{$validation422}new OA\\Response(response: '200'", $line);
    }

    $lines[$i] = $line;
}

file_put_contents($path, implode('', $lines));
echo "Provinces index operations updated.\n";