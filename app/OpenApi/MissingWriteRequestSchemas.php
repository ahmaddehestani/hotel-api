<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'ProvinceWriteRequest', type: 'object', required: ['name', 'slug'], properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'description', schema: new OA\Schema(type: ['string', 'null'])), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
final class MissingWriteRequestSchemas
{
}