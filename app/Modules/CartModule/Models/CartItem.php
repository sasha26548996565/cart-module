<?php

declare(strict_types=1);

namespace App\Modules\CartModule\Models;

use App\Modules\ProductsModule\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_price',
        'quantity',
        'cart_id',
        'product_id',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id', 'id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getTotalPrice(): float
    {
        return $this->product->price * $this->quantity;
    }
}
