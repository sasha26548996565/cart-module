<?php

declare(strict_types=1);

namespace App\Modules\CategoriesModule\MoonShine\Pages;

use App\Modules\CategoriesModule\MoonShine\Resources\CategoryResource;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Fields\Slug;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\TinyMce\Fields\TinyMce;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

class CategoryFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Text::make('Name')->required()->reactive(),
            Slug::make('Slug')->required()->from('name')->unique()->live(),
            TinyMCE::make('Description'),
            Switcher::make('Is active'),
            BelongsTo::make(label: 'Parent', resource: CategoryResource::class)->nullable(),
        ];
    }
}
