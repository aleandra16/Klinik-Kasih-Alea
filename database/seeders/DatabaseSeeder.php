<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.com'],
            [
                'name' => 'Administrator Klinik',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dokter@klinik.com'],
            [
                'name' => 'dr. Alea Kasih',
                'password' => Hash::make('password'),
                'role' => 'dokter',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@klinik.com'],
            [
                'name' => 'Petugas Pendaftaran',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );
    }
}