<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart\Commands;

use App\Modules\CartModule\Models\CartItem;
use App\Modules\CartModule\Traits\Generatable;

class RemoveProductFromCartCommand
{
    use Generatable;

    public function handle(CartItem $cartItem): void
    {
        $cartItem->delete();
    }
}
