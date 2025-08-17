<?php

use App\Modules\CartModule\Http\Controllers\Api\CartController;
use Illuminate\Support\Facades\Route;

Route::prefix('cart')->controller(CartController::class)->group(function (): void {
    Route::get('/get', 'getCart');

    Route::post('/add-product/{product}/{quantity?}', 'addProduct');
    Route::post('/update-quantity-product/{cartItem}/{quantity}', 'updateQuantity');
    Route::post('/remove-product/{cartItem}', 'removeProduct');

    Route::delete('/clear', 'clear');
});
