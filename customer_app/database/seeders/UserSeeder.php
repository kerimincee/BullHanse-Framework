<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Satıcı Kullanıcısı
        User::updateOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'John Seller',
                'password' => Hash::make('password'),
                'role' => 'seller',
            ]
        );

        // Müşteri Kullanıcısı
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Jane Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );
    }
}
