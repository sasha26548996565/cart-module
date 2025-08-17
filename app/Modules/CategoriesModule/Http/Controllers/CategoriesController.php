<?php

namespace App\Modules\CategoriesModule\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\CategoriesModule\Http\OpenAPI\CategoriesIndexContract;
use App\Modules\CategoriesModule\Http\OpenAPI\CategoriesShowContract;
use App\Modules\CategoriesModule\Models\Category;
use App\Modules\CategoriesModule\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoriesController extends Controller implements CategoriesIndexContract, CategoriesShowContract
{
    public function index(): ResourceCollection
    {
        return CategoryResource::collection(
            Category::query()->activeAndOrdered()->get()
        );
    }

    public function show(Category $category): CategoryResource
    {
        $category->load('children');

        return new CategoryResource($category);
    }
}
