<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\Contracts\Storage;

class FakeIdentityStorage implements CartIdentityStorageContract
{
    public function getId(): string
    {
        return 'test';
    }
}
