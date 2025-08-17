<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\Contracts\Storage;

interface CartIdentityStorageContract
{
    public function getId(): string;
}
