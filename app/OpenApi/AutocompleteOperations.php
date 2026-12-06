<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'AutocompleteData', type: 'object', required: ['cities', 'hotels'], properties: [
    new OA\Property(property: 'cities', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
    new OA\Property(property: 'hotels', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'object'))),
])]
#[OA\Schema(component: 'ApiSuccessAutocompleteResource', allOf: [new OA\Schema(ref: '#/components/schemas/ApiSuccessEnvelope'), new OA\Schema(type: 'object', properties: [new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/AutocompleteData'))])])]
#[OA\Operation(method: 'get', path: '/api/v1/autocomplete', operationId: 'api_v1_autocomplete_index_get', summary: 'جست‌وجوی سریع شهر و هتل', parameters: [new OA\Parameter(name: 'q', in: 'query', required: true, schema: new OA\Schema(type: 'string', minLength: 2, maxLength: 100))], responses: [new OA\Response(response: '200', description: 'نتایج جست‌وجو', content: [new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiSuccessAutocompleteResource'))]), new OA\Response(response: '422', description: 'ورودی نامعتبر'), new OA\Response(response: '429', description: 'محدودیت درخواست')])]
#[OA\Operation(method: 'head', path: '/api/v1/autocomplete', operationId: 'api_v1_autocomplete_index_head', summary: 'جست‌وجوی سریع شهر و هتل', parameters: [new OA\Parameter(name: 'q', in: 'query', required: true, schema: new OA\Schema(type: 'string', minLength: 2, maxLength: 100))], responses: [new OA\Response(response: '200', description: 'بدون بدنه'), new OA\Response(response: '422', description: 'ورودی نامعتبر'), new OA\Response(response: '429', description: 'محدودیت درخواست')])]
class AutocompleteOperations {}