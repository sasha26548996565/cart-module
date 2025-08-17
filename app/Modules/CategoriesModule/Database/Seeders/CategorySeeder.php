<?php

namespace App\Modules\CategoriesModule\Database\Seeders;

use App\Modules\CategoriesModule\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::factory()->randomActive()->count(100)->create();
    }
}
