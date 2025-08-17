<?php

namespace App\Modules\ProductsModule\Database\Seeders;

use App\Modules\ProductsModule\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory()->randomActive()->count(100)->create();
    }
}
