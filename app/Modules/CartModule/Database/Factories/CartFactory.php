<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Database\Factories;

use App\Modules\CartModule\Models\Cart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cart>
 */
class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        return [
            'storage_id' => 'test',
        ];
    }
}
