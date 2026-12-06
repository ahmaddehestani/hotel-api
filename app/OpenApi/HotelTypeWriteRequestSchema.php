<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'HotelTypeWriteRequest', type: 'object', required: ['name', 'slug'], properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'is_active', schema: new OA\Schema(type: 'boolean')), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
final class HotelTypeWriteRequestSchema
{
}