<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\DTOs\Cart;

use MoonShine\Support\Traits\Makeable;

final readonly class GetCartDTO
{
    use Makeable;

    public function __construct(
        public string $storage_id,
        public ?int $user_id
    ) {
    }
}
