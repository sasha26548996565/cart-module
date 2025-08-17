<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Tests\Feature;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Models\CartItem;
use App\Modules\CartModule\Services\Cart\CartService;
use App\Modules\ProductsModule\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;
    private Cart $cart;

    protected function setUp(): void
    {
        parent::setUp();

        CartService::fake();

        $this->product = Product::factory()->create([
            'price' => 100,
            'quantity_in_storage' => 10,
        ]);
        $this->cart = Cart::factory()->create();
    }

    public function test_add_product_to_cart(): void
    {
        $response = $this->postJson("/api/cart/add-product/{$this->product->id}/2");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['status' => true]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
    }

    public function test_get_cart(): void
    {
        $response = $this->getJson('/api/cart/get');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure(['cart']);
    }

    public function test_update_product_quantity_in_cart(): void
    {
        $cartItem = CartItem::factory()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $response = $this->postJson("/api/cart/update-quantity-product/{$cartItem->id}/5");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['status' => true]);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 5,
        ]);
    }

    public function test_remove_product_from_cart(): void
    {
        $cartItem = CartItem::factory()->create();

        $response = $this->postJson("/api/cart/remove-product/{$cartItem->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['status' => true]);

        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_clear_cart(): void
    {
        CartItem::factory()->count(3)->create();

        $response = $this->deleteJson('/api/cart/clear');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson(['status' => true]);

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cannot_add_product_when_not_enough_stock(): void
    {
        $product = Product::factory()->create([
            'price' => 100,
            'quantity_in_storage' => 2,
        ]);

        $response = $this->postJson("/api/cart/add-product/{$product->id}/5");

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function test_cannot_add_product_when_quantity_is_not_correct(): void
    {
        $product = Product::factory()->create([
            'price' => 100,
            'quantity_in_storage' => 2,
        ]);

        $response = $this->postJson("/api/cart/add-product/{$product->id}/-1");

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function test_cannot_update_product_when_not_enough_stock(): void
    {
        $cartItem = CartItem::factory()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $response = $this->postJson("/api/cart/update-quantity-product/{$cartItem->id}/11");

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    public function test_cart_total_price_is_correct(): void
    {
        $product1 = Product::factory()->create([
            'price' => 100,
            'quantity_in_storage' => 10,
        ]);

        $product2 = Product::factory()->create([
            'price' => 200,
            'quantity_in_storage' => 10,
        ]);

        $cartItem1 = CartItem::factory()->create([
            'product_id' => $product1->id,
            'quantity' => 2,
        ]);

        $cartItem2 = CartItem::factory()->create([
            'product_id' => $product2->id,
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/cart/get');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'totalPrice' => $product1->price * $cartItem1->quantity + $product2->price * $cartItem2->quantity,
            ])
            ->assertJsonStructure([
                'cart',
                'totalPrice',
            ]);
    }
}
