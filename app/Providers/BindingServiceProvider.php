<?php

declare(strict_types=1);

namespace App\Providers;

use App\Modules\CartModule\Services\Cart\CartService;
use App\Modules\CartModule\Support\Contracts\Cart\CartServiceContract;
use App\Modules\CartModule\Support\Contracts\Storage\CartIdentityStorageContract;
use App\Modules\CartModule\Support\StorageIdenties\SessionIdentityStorage;
use Illuminate\Support\ServiceProvider;

class BindingServiceProvider extends ServiceProvider
{
    public array $bindings = [
        CartServiceContract::class => CartService::class,
        CartIdentityStorageContract::class => SessionIdentityStorage::class,
    ];
}
