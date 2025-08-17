<?php

declare(strict_types=1);

namespace App\Modules\CategoriesModule\MoonShine\Resources;

use App\Modules\CategoriesModule\Models\Category;
use App\Modules\CategoriesModule\MoonShine\Pages\CategoryDetailPage;
use App\Modules\CategoriesModule\MoonShine\Pages\CategoryFormPage;
use App\Modules\CategoriesModule\MoonShine\Pages\CategoryIndexPage;
use Leeto\MoonShineTree\Resources\TreeResource;
use MoonShine\MenuManager\Attributes\Group;

#[Group('Catalog')]
/**
 * @extends ModelResource<Category, CategoryIndexPage, CategoryFormPage, CategoryDetailPage>
 */
class CategoryResource extends TreeResource
{
    protected string $model = Category::class;

    protected string $title = 'Categories';

    protected string $sortColumn = 'sort_order';

    protected string $column = 'name';

    protected function pages(): array
    {
        return [
            CategoryIndexPage::class,
            CategoryFormPage::class,
            CategoryDetailPage::class,
        ];
    }

    /**
     * @param Category $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'sort_order' => ['nullable', 'integer'],
        ];
    }

    public function treeKey(): ?string
    {
        return 'parent_id';
    }

    public function sortKey(): string
    {
        return $this->getSortColumn();
    }
}
