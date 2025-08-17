<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart\Commands;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Support\DTOs\Cart\AddProductDTO;
use App\Modules\CartModule\Traits\Generatable;
use App\Modules\ProductsModule\Models\Product;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AddProductToCartCommand
{
    use Generatable;

    public function handle(Product $product, string $storageId, AddProductDTO $params): void
    {
        DB::beginTransaction();

        try {
            $cart = Cart::updateOrCreate([
                'storage_id' => $storageId,
            ], $this->generateCartAuthParams($storageId));

            $this->trySetCartItems($cart, $product, $params->quantity);

            DB::commit();
        } catch (Exception $exception) {
            DB::rollback();

            throw new HttpException(
                Response::HTTP_INTERNAL_SERVER_ERROR,
                'Internal Server Error'
            );
        }
    }

    private function trySetCartItems(Cart $cart, Product $product, int $quantity): void
    {
        if ($product->isAvailableQuantity($quantity) == false) {
            throw new Exception('not correct quantity');
        }

        $cart->cartItems()->updateOrCreate([
            'product_id' => $product->id,
        ], [
            'product_price' => $product->price,
            'quantity' => $quantity,
        ]);
    }
}
