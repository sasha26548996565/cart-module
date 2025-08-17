<?php

namespace Database\Seeders;

use App\Modules\CategoriesModule\Database\Seeders\CategorySeeder;
use App\Modules\ProductsModule\Database\Seeders\ProductSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MoonShineUserSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
