<?php

namespace Database\Factories;

use App\Models\Gereja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gereja>
 */
class GerejaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->randomElement([
            'HKBP', 'GPIB', 'GKI', 'Bethel', 'Pentakosta',
            'Katolik', 'Advent', 'Methodist', 'Kristen Protestan',
        ]);

        return [
            'nama_gereja' => 'Gereja ' . $nama . ' ' . fake()->city(),
            'alamat' => fake()->address(),
            'telepon' => fake()->optional()->numerify('0##-####-####'),
        ];
    }
}
