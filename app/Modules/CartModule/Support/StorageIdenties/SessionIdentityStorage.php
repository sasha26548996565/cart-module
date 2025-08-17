<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Support\StorageIdenties;

use App\Modules\CartModule\Support\Contracts\Storage\CartIdentityStorageContract;
use Illuminate\Support\Facades\Session;

class SessionIdentityStorage implements CartIdentityStorageContract
{
    public function getId(): string
    {
        return Session::getId();
    }
}
