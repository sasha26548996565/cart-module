<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Services\Cart\Commands;

use App\Modules\CartModule\Models\Cart;

class ClearCartCommand
{
    public function handle(Cart $cart): void
    {
        $cart->delete();
    }
}
