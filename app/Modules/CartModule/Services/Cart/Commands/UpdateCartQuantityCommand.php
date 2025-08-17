<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart\Commands;

use App\Modules\CartModule\Models\CartItem;
use App\Modules\CartModule\Support\DTOs\Cart\UpdateProductDTO;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UpdateCartQuantityCommand
{
    public function handle(CartItem $cartItem, UpdateProductDTO $params): void
    {
        DB::beginTransaction();

        try {
            if ($cartItem->product->isAvailableQuantity($params->quantity) == false) {
                throw new Exception('not correct quantity');
            }

            $cartItem->update([
                'quantity' => $params->quantity,
            ]);

            DB::commit();
        } catch (Exception $exception) {
            DB::rollback();

            throw new HttpException(
                Response::HTTP_INTERNAL_SERVER_ERROR,
                'Internal Server Error'
            );
        }
    }
}
