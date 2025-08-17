<?php

namespace App\Modules\CategoriesModule\Database\Factories;

use App\Modules\CategoriesModule\Models\Category;
use App\Traits\Factories\HasActiveFactoryState;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    use HasActiveFactoryState;

    protected $model = Category::class;

    public function definition(): array
    {
        $parent = Category::query()->inRandomOrder()->first();

        return [
            'name' => fake()->word(),
            'slug' => fake()->slug(),
            'description' => fake()->sentence(),
            'image' => fake()->imageUrl(),
            'parent_id' => $parent?->id ?? null,
        ];
    }
}
