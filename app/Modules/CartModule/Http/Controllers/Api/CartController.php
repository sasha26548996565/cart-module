<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Http\Controllers\Api;

use OpenApi\Attributes as OA;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\CartModule\Models\CartItem;
use App\Modules\ProductsModule\Models\Product;
use App\Modules\CartModule\Support\DTOs\Cart\AddProductDTO;
use App\Modules\CartModule\Support\DTOs\Cart\UpdateProductDTO;
use App\Modules\CartModule\Support\Contracts\Cart\CartServiceContract;

class CartController extends Controller
{
    public function __construct(
        private CartServiceContract $cartService,
    ) {
    }

    #[OA\Get(
        path: '/cart/get',
        summary: 'Get cart contents',
        tags: ['Cart'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Cart retrieved successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'cart', type: 'object'),
                        new OA\Property(property: 'totalPrice', type: 'float'),
                    ]
                )
            ),
        ]
    )]
    public function getCart(): JsonResponse
    {
        $cart = $this->cartService->getCart();

        return new JsonResponse([
            'cart' => $cart,
            'totalPrice' => $cart?->getCartTotal(),
        ]);
    }

    #[OA\Post(
        path: '/cart/add-product/{productId}/{quantity}',
        summary: 'Add product to cart',
        tags: ['Cart'],
        parameters: [
            new OA\Parameter(name: 'productId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'quantity', in: 'path', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product added'),
        ]
    )]
    public function addProduct(Product $product, int $quantity = 1): JsonResponse
    {
        $this->cartService->addProduct($product, AddProductDTO::make(
            quantity: $quantity
        ));

        return new JsonResponse([
            'status' => true,
        ]);
    }

    #[OA\Post(
        path: '/cart/update-quantity-product/{cartItemId}/{quantity}',
        summary: 'Update cart item quantity',
        tags: ['Cart'],
        parameters: [
            new OA\Parameter(name: 'cartItemId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'quantity', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Quantity updated'),
        ]
    )]
    public function updateQuantity(CartItem $cartItem, int $quantity): JsonResponse
    {
        $this->cartService->updateQuantity($cartItem, UpdateProductDTO::make(
            quantity: $quantity
        ));

        return new JsonResponse([
            'status' => true,
        ]);
    }

    #[OA\Post(
        path: '/cart/remove-product/{cartItemId}',
        summary: 'Remove product from cart',
        tags: ['Cart'],
        parameters: [
            new OA\Parameter(name: 'cartItemId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Product removed'),
        ]
    )]
    public function removeProduct(CartItem $cartItem): JsonResponse
    {
        $this->cartService->removeProduct($cartItem);

        return new JsonResponse([
            'status' => true,
        ]);
    }

    #[OA\Delete(
        path: '/cart/clear',
        summary: 'Clear the cart',
        tags: ['Cart'],
        responses: [
            new OA\Response(response: 200, description: 'Cart cleared'),
        ]
    )]
    public function clear(): JsonResponse
    {
        $this->cartService->clearCart();

        return new JsonResponse([
            'status' => true,
        ]);
    }
}
