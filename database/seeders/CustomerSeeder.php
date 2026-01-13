<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'email' => 'customer1@example.com',
            'password' => Hash::make('123456'),
            'full_name' => 'Customer 1',
            'phone_number' => '0123456789',
            'address' => 'Hà Nội',
            'loyalty_points' => 0,
            'is_active' => true,
        ]);
    }
}
