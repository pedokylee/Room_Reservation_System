<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Check if users already exist to avoid duplicates
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }

        if (!User::where('email', 'observer@example.com')->exists()) {
            User::create([
                'name' => 'Observer User',
                'email' => 'observer@example.com',
                'password' => Hash::make('password'),
                'role' => 'observer',
            ]);
        }

        if (!User::where('email', 'user@example.com')->exists()) {
            User::create([
                'name' => 'Regular User',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }

        // Additional demo users
        $demoUsers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'role' => 'user'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'role' => 'user'
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob@example.com',
                'role' => 'observer'
            ],
        ];

        foreach ($demoUsers as $demoUser) {
            if (!User::where('email', $demoUser['email'])->exists()) {
                User::create([
                    'name' => $demoUser['name'],
                    'email' => $demoUser['email'],
                    'password' => Hash::make('password'),
                    'role' => $demoUser['role'],
                ]);
            }
        }
    }
}