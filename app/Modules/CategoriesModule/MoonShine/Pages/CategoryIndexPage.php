<?php

declare(strict_types=1);

namespace App\Modules\CategoriesModule\MoonShine\Pages;

use App\Modules\CategoriesModule\MoonShine\Resources\CategoryResource;
use Leeto\MoonShineTree\View\Components\TreeComponent;
use MoonShine\Laravel\Pages\Crud\IndexPage;

class CategoryIndexPage extends IndexPage
{
    protected function mainLayer(): array
    {
        /** @var CategoryResource $resource */
        $resource = $this->getResource();

        return [
            ...$this->getPageButtons(),
            TreeComponent::make($resource),
        ];
    }
}
