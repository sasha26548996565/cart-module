<?php

namespace App\Modules\CategoriesModule\Builders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CategoryBuilder extends Builder
{
    public function activeAndOrdered(): self
    {
        return $this->with(['children'])->active()->ordered()->withoutParent();
    }

    public function activeAndOrderedDesc(): self
    {
        return $this->with(['children'])->active()->orderedDesc()->withoutParent();
    }

    public function withoutParent(): self
    {
        return $this->whereNull('parent_id');
    }

    public function activeByIdOrSlug($value, $field = 'id'): ?Model
    {
        return $this->where($field, $value)
            ->orWhere('slug', $value)
            ->active()
            ->firstOrFail();
    }
}
