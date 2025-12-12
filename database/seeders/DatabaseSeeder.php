<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        // Dokter
        User::updateOrCreate(
            ['email' => 'dokter@example.com'],
            [
                'name' => 'Dokter Satu',
                'password' => Hash::make('password'),
                'role' => 'dokter',
            ]
        );

        // Farmasi
        User::updateOrCreate(
            ['email' => 'farmasi@example.com'],
            [
                'name' => 'Farmasi Satu',
                'password' => Hash::make('password'),
                'role' => 'farmasi',
            ]
        );
    }
}
