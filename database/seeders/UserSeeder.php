<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed 5 sample users: 1 admin + 4 regular users
     * Password for all: 'password'
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '08457899046',
                'password' => Hash::make('admin12345'),
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@library.com',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@library.com', 
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@library.com',
                'phone' => '081234567893',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
            [
                'name' => 'Dewi Sartika',
                'email' => 'dewi@library.com',
                'phone' => '081234567894',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}

