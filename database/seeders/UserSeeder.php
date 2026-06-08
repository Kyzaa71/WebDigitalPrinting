<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Agus Eko',
            'email'     => 'admin@gmail.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'phone'     => '081234567890',
            'is_active' => true,
        ]);

        // Operator 1
        User::create([
            'name'      => 'Budi Santoso',
            'email'     => 'operator1@gmail.com',
            'password'  => Hash::make('operator123'),
            'role'      => 'operator',
            'phone'     => '082345678901',
            'is_active' => true,
        ]);

        // Operator 2
        User::create([
            'name'      => 'Siti Rahayu',
            'email'     => 'operator2@gmail.com',
            'password'  => Hash::make('operator123'),
            'role'      => 'operator',
            'phone'     => '083456789012',
            'is_active' => true,
        ]);
    }
}