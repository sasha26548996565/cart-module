<?php

namespace Database\Seeders;

use MoonShine\Laravel\Models\MoonshineUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MoonShineUserSeeder extends Seeder
{
    public function run(): void
    {
        MoonshineUser::factory()->create([
            'name' => 'Vadim',
            'email' => 'dimitrienkov0@gmail.com',
            'password' => Hash::make('password'),
        ]);
    }
}
