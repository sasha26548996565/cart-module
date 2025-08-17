<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\Contracts\Cart;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Models\CartItem;
use App\Modules\CartModule\Support\DTOs\Cart\AddProductDTO;
use App\Modules\CartModule\Support\DTOs\Cart\UpdateProductDTO;
use App\Modules\ProductsModule\Models\Product;

interface CartServiceContract
{
    public function addProduct(Product $product, AddProductDTO $params): void;
    public function removeProduct(CartItem $cartItem): void;
    public function updateQuantity(CartItem $cartItem, UpdateProductDTO $params): void;
    public function clearCart(): void;
    public function getCart(): ?Cart;
}
