<?php

declare(strict_types=1);

namespace App\Modules\ProductsModule\Models;

use App\Traits\Models\HasActiveStatus;
use App\Traits\Models\HasUUID;
use App\Traits\Models\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use HasActiveStatus;
    use HasUUID;
    use Sortable;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'quantity_in_storage',
        'is_active',
        'sort_order',
    ];

    public function isAvailableQuantity(int $cartQuantity): bool
    {
        return ($cartQuantity >= 0) && ($this->quantity_in_storage >= $cartQuantity);
    }
}
