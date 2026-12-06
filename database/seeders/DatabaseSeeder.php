<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan wajib: users -> beasiswa -> periods -> memiliki
        $this->call([
            UserSeeder::class,
            BeasiswaSeeder::class,
        ]);
    }
}