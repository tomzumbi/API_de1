<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        MenuItem::insert([
            [
                'name' => 'Cơm gà',
                'category' => 'Main Course',
                'price' => 50000,
                'is_available' => true,
            ],
            [
                'name' => 'Phở bò',
                'category' => 'Main Course',
                'price' => 45000,
                'is_available' => true,
            ],
        ]);

    }
}
