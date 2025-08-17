<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart\Queries;

use App\Modules\CartModule\Models\Cart;
use App\Modules\CartModule\Support\DTOs\Cart\GetCartDTO;
use Illuminate\Database\Eloquent\Builder;

class GetCartQuery
{
    public function handle(GetCartDTO $params): ?Cart
    {
        $userId = $params->user_id;

        return Cart::with(['cartItems', 'user', 'cartItems.product'])
            ->where('storage_id', $params->storage_id)
            ->when($userId, function (Builder $query) use ($userId): void {
                $query->orWhere('user_id', $userId);
            })->first();
    }
}
