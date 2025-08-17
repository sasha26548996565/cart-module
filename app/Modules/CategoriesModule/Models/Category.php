<?php

namespace App\Modules\CategoriesModule\Models;

use App\Modules\CategoriesModule\Builders\CategoryBuilder;
use App\Traits\Models\HasActiveStatus;
use App\Traits\Models\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    use HasActiveStatus;
    use Sortable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'is_active',
        'sort_order',
    ];

    public function newEloquentBuilder($query): CategoryBuilder
    {
        return new CategoryBuilder($query);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->newQuery()->activeByIdOrSlug($value, $field ?? 'id');
    }
}
