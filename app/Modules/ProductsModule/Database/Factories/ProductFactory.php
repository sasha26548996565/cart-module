<?php

namespace App\Modules\ProductsModule\Database\Factories;

use App\Modules\ProductsModule\Models\Product;
use App\Traits\Factories\HasActiveFactoryState;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    use HasActiveFactoryState;

    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid,
            'name' => fake()->words(3, true),
            'slug' => fake()->slug(),
            'price' => fake()->randomFloat(2, 10, 1000),
            'quantity_in_storage' => fake()->numberBetween(0, 100),
        ];
    }
}
