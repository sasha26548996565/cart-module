<?php

namespace App\Modules\CategoriesModule\Http\OpenAPI;

use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

interface CategoriesIndexContract
{
    #[OA\Get(
        path: '/categories',
        operationId: 'getCategories',
        tags: ['Categories'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Categories list',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/CategoryResource')
                )
            ),
        ]
    )]
    public function index(): ResourceCollection;
}
