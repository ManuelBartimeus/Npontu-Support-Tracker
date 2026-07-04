<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrator account
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'              => 'System Administrator',
                'phone'             => '+233 20 000 0001',
                'department'        => 'IT Support',
                'role'              => 'admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Support Personnel 1
        User::firstOrCreate(
            ['email' => 'support1@example.com'],
            [
                'name'              => 'John Mensah',
                'phone'             => '+233 20 000 0002',
                'department'        => 'Application Services',
                'role'              => 'support',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Support Personnel 2
        User::firstOrCreate(
            ['email' => 'support2@example.com'],
            [
                'name'              => 'Mary Asante',
                'phone'             => '+233 20 000 0003',
                'department'        => 'Infrastructure',
                'role'              => 'support',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Support Personnel 3 (bonus)
        User::firstOrCreate(
            ['email' => 'support3@example.com'],
            [
                'name'              => 'Kwame Boateng',
                'phone'             => '+233 20 000 0004',
                'department'        => 'Database Administration',
                'role'              => 'support',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
