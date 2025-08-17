<?php

namespace App\Modules\CategoriesModule\Resources;

use App\Modules\CategoriesModule\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * @property Category $resource
 */
#[OA\Schema(
    schema: 'CategoryResource',
    required: ['id', 'name', 'slug', 'description', 'image', 'children'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', minimum: 1),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'image', type: 'string', nullable: true),
        new OA\Property(property: 'children', type: 'array', items: new OA\Items(ref: '#/components/schemas/CategoryResource', )),
    ]
)]
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'slug' => $this->resource->slug,
            'description' => $this->resource->description,
            'image' => $this->resource->image,
            'children' => CategoryResource::collection($this->whenLoaded('children')),
        ];
    }
}
