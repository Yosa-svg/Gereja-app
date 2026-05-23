<?php

namespace Database\Factories;

use App\Models\Gereja;
use App\Models\Jadwal;
use App\Models\Pendeta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jadwal>
 */
class JadwalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaIbadah = fake()->randomElement([
            'Ibadah Minggu Pagi',
            'Ibadah Minggu Sore',
            'Ibadah Pemuda',
            'Ibadah Wanita',
            'Ibadah Keluarga',
            'Kebaktian Doa',
            'Ibadah Natal',
            'Ibadah Paskah',
            'Ibadah Hari Raya',
        ]);

        return [
            'nama_ibadah' => $namaIbadah,
            'tanggal' => fake()->dateTimeBetween('-3 months', '+3 months')->format('Y-m-d'),
            'jam' => fake()->randomElement(['07:00:00', '09:00:00', '11:00:00', '17:00:00', '19:00:00']),
            'nama_imam' => fake()->optional(0.6)->name('male'),
            'keterangan' => fake()->optional(0.4)->sentence(),
            'gereja_id' => Gereja::factory(),
            'pendeta_id' => Pendeta::factory(),
            'user_id' => User::factory(),
        ];
    }
}
