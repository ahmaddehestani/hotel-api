<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'AmenityUpdateRequest', type: 'object', properties: [new OA\Property(property: 'amenity_category_id', schema: new OA\Schema(type: 'integer', minimum: 1)), new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180))])]
final class AmenityUpdateRequestSchema
{
}