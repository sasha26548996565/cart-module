<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Models\CartItem;
use App\Modules\CartModule\Services\Cart\Commands\AddProductToCartCommand;
use App\Modules\CartModule\Services\Cart\Commands\ClearCartCommand;
use App\Modules\CartModule\Services\Cart\Commands\RemoveProductFromCartCommand;
use App\Modules\CartModule\Services\Cart\Commands\UpdateCartQuantityCommand;
use App\Modules\CartModule\Services\Cart\Queries\GetCartQuery;
use App\Modules\CartModule\Support\Contracts\Cart\CartServiceContract;
use App\Modules\CartModule\Support\Contracts\Storage\CartIdentityStorageContract;
use App\Modules\CartModule\Support\Contracts\Storage\FakeIdentityStorage;
use App\Modules\CartModule\Support\DTOs\Cart\AddProductDTO;
use App\Modules\CartModule\Support\DTOs\Cart\GetCartDTO;
use App\Modules\CartModule\Support\DTOs\Cart\UpdateProductDTO;
use App\Modules\ProductsModule\Models\Product;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class CartService implements CartServiceContract
{
    public function __construct(
        private AddProductToCartCommand $addProductToCartCommand,
        private RemoveProductFromCartCommand $removeProductFromCartCommand,
        private UpdateCartQuantityCommand $updateCartQuantityCommand,
        private ClearCartCommand $clearCartCommand,
        private GetCartQuery $getCartQuery,
        private CartIdentityStorageContract $cartIdentity
    ) {
    }

    public static function fake(): void
    {
        App::bind(CartIdentityStorageContract::class,  FakeIdentityStorage::class);
    }

    public function addProduct(Product $product, AddProductDTO $params): void
    {
        $this->addProductToCartCommand->handle($product, $this->cartIdentity->getId(), $params);
    }

    public function removeProduct(CartItem $cartItem): void
    {
        $this->removeProductFromCartCommand->handle($cartItem);
    }

    public function updateQuantity(CartItem $cartItem, UpdateProductDTO $params): void
    {
        $this->updateCartQuantityCommand->handle($cartItem, $params);
    }

    public function clearCart(): void
    {
        $this->clearCartCommand->handle($this->getCart());
    }

    public function getCart(): ?Cart
    {
        return $this->getCartQuery->handle(GetCartDTO::make(
            storage_id: $this->cartIdentity->getId(),
            user_id: Auth::id()
        ));
    }
}
