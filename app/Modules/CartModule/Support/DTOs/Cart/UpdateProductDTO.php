<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\DTOs\Cart;

use MoonShine\Support\Traits\Makeable;

final readonly class UpdateProductDTO
{
    use Makeable;

    public function __construct(
        public int $quantity,
    ) {
    }
}
