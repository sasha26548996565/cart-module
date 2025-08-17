<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Traits;

use Illuminate\Support\Facades\Auth;

trait Generatable
{
    public function generateCartAuthParams(string $storageId): array
    {
        $params = [
            'storage_id' => $storageId,
        ];

        if (Auth::check()) {
            $params['user_id'] = Auth::id();
        }

        return $params;
    }
}
