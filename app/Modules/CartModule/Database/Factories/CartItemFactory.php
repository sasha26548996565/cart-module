<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Database\Factories;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Models\CartItem;
use App\Modules\ProductsModule\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartItem>
 */
class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition(): array
    {
        $product = Product::inRandomOrder()->first();
        $cart = Cart::inRandomOrder()->first();

        return [
            'quantity' => $product->quantity_in_storage,
            'product_price' => $product->price,
            'product_id' => $product->id,
            'cart_id' => $cart->id,
        ];
    }
}
