<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'first_name' => 'Admin',
                'last_name' => '(default)',
                'email' => 'admin@gmail.com',
                'email_verified_at' => now(),
                'password' => '12345678',
                'terms' => true,
                'role' => 'Admin',
                'status' => 'Active',
            ],
            [
                'is_admin_created' => true,
                'first_name' => 'User',
                'last_name' => '(default)',
                'email' => 'user@gmail.com',
                'email_verified_at' => now(),
                'password' => '12345678',
                'member_type' => 'Muso',
                'role' => 'User',
                'status' => 'Active',
            ],
        ];

        foreach ($users as $user) {
            // Create Admin and BusinessOwner under User model
                User::create([
                    'first_name'        => $user['first_name'],
                    'last_name'         => $user['last_name'] ?? null,
                    'email'             => $user['email'],
                    'email_verified_at' => $user['email_verified_at'],
                    'password'          => Hash::make($user['password']),
                    'is_admin_created'  => $user['is_admin_created'] ?? false,
                    'member_type'       => $user['member_type'] ?? null,
                    'role'              => $user['role'],
                    'status'            => $user['status'],
                ]);
            
        }
    }

}
