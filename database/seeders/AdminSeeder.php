<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@gmail.com'])
            ->forceFill([
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ])
            ->save();

        User::firstOrNew(['email' => 'test@example.com'])
            ->forceFill([
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ])
            ->save();
    }
}