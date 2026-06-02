<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin SR12
        User::updateOrCreate(
            ['email' => 'adminsr12@gmail.com'],
            [
                'name' => 'Admin SR12',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        // Owner SR12
        User::updateOrCreate(
            ['email' => 'ownersr12@gmail.com'],
            [
                'name' => 'Owner SR12',
                'password' => Hash::make('12345678'),
                'role' => 'owner',
            ]
        );
    }
}