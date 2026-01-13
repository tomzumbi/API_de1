<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        Table::insert([
            ['table_number' => 1, 'capacity' => 4],
            ['table_number' => 2, 'capacity' => 6],
        ]);
    }
}
