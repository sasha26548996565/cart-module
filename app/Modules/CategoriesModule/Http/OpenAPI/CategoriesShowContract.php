<?php

namespace App\Modules\CategoriesModule\Http\OpenAPI;

use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

interface CategoriesShowContract
{
    #[OA\Get(
        path: '/categories/{slug}',
        operationId: 'getCategory',
        tags: ['Categories'],
        parameters: [
            new OA\Parameter(
                name: 'slug',
                in: 'path',
                description: 'Category ID or slug',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Category data',
                content: new OA\JsonContent(ref: '#/components/schemas/CategoryResource')
            ),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function index(): ResourceCollection;
}
