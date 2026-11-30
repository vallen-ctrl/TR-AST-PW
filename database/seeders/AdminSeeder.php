<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    public function run(): void
    {
        
        User::firstOrNew(['email' => 'admin@gmail.com'])
            ->forceFill([
                'name' => 'Admin',
                'password' => 'admin123',
                'role' => 'admin',
            ])
            ->save();

        
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ]
        );

        $this->call([
            BeasiswaSeeder::class,
        ]);
    }
}