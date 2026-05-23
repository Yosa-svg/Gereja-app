<?php

namespace Database\Factories;

use App\Models\Pendeta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pendeta>
 */
class PendetaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pendeta' => 'Pdt. ' . fake()->name('male'),
            'telepon' => fake()->optional()->numerify('08##-####-####'),
            'alamat' => fake()->optional()->address(),
        ];
    }
}
