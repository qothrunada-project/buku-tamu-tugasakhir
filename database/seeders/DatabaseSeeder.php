<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Tamu;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'role' => '0',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('Admin@123456'),
        ]);
        User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => bcrypt('Petugas@123456'),
        ]);

        Tamu::factory()->count(500)->create();
    }
}
