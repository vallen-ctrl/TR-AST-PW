<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public const JUMLAH_MAHASISWA = 150;

    public function run(): void
    {
        $faker = Factory::create('id_ID');
        $faker->seed(1234);

        $now = now()->format('Y-m-d H:i:s');
        $password = Hash::make('password');

        $rows = [[
            'name'              => 'Admin Beasiswa',
            'email'             => 'admin@example.com',
            'role'              => 'admin',
            'email_verified_at' => $now,
            'password'          => $password,
            'remember_token'    => Str::random(10),
            'created_at'        => $now,
            'updated_at'        => $now,
        ]];

        for ($i = 1; $i <= self::JUMLAH_MAHASISWA; $i++) {

            $dibuat = $faker->dateTimeBetween('-16 months', '-12 months')->format('Y-m-d H:i:s');

            $rows[] = [
                'name'              => $faker->firstName() . ' ' . $faker->lastName(),
                'email'             => sprintf('mhs%03d@example.com', $i),
                'role'              => 'user',
                'email_verified_at' => $dibuat,
                'password'          => $password,
                'remember_token'    => Str::random(10),
                'created_at'        => $dibuat,
                'updated_at'        => $dibuat,
            ];
        }

        DB::table('users')->upsert($rows, ['email'], ['name', 'role', 'password', 'updated_at']);
    }
}