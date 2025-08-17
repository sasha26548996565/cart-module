<?php

use App\Modules\CategoriesModule\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->group(static function (): void {
    Route::get('/', [CategoriesController::class, 'index'])->name('api.categories.index');
    Route::get('/{category}', [CategoriesController::class, 'show'])->name('api.categories.show');
});
