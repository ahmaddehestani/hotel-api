<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'AdminUserCreateRequest', type: 'object', required: ['name', 'email', 'password', 'password_confirmation'], properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 255)), new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email', maxLength: 255)), new OA\Property(property: 'password', schema: new OA\Schema(type: 'string')), new OA\Property(property: 'password_confirmation', schema: new OA\Schema(type: 'string'))])]
#[OA\Schema(component: 'ProvinceWriteRequest', type: 'object', required: ['name', 'slug'], properties: [new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', maxLength: 150)), new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string', maxLength: 180)), new OA\Property(property: 'description', schema: new OA\Schema(type: ['string', 'null'])), new OA\Property(property: 'sort_order', schema: new OA\Schema(type: 'integer', minimum: 0))])]
final class MissingWriteRequestSchemas
{
}