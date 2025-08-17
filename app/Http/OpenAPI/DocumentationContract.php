<?php

namespace App\Http\OpenAPI;

use OpenApi\Attributes as OA;

#[OA\Info(version: '0.1', title: 'API Documentation')]
#[OA\Server(
    url: '/api',
)]
class DocumentationContract
{
}
