<?php

namespace Database\Factories;

use App\Models\Pejabat;
use App\Models\TujuanKunjungan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TamuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_user' => User::inRandomOrder()->first()?->id,

            'id_pejabat' => Pejabat::inRandomOrder()->first()?->id_pejabat,

            'id_tujuan' => TujuanKunjungan::inRandomOrder()->first()?->id_tujuan,

            'nama' => fake()->name(),

            'telepon' => fake()->phoneNumber(),

            'instansi' => fake()->company(),

            // tanggal acak 1 Januari 2025 - Hari ini
            'tanggal_kunjungan' => fake()->dateTimeBetween(
                '2025-01-01',
                '2026-12-31'
            )->format('Y-m-d'),

            'keperluan' => fake()->sentence(),
        ];
    }
}
