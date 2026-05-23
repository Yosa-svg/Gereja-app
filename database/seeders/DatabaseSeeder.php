<?php

namespace Database\Seeders;

use App\Models\Gereja;
use App\Models\Jadwal;
use App\Models\Pendeta;
use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 1 akun admin utama
        User::factory()->admin()->create([
            'name' => 'Admin Gereja',
            'email' => 'admin@gereja.test',
        ]);

        // Buat 2 akun operator
        User::factory(2)->create();

        // Buat 5 data gereja
        $gerejas = Gereja::factory(5)->create();

        // Buat 10 data pendeta
        $pendetas = Pendeta::factory(10)->create();

        // Buat 30 jadwal ibadah menggunakan gereja & pendeta yang sudah ada
        $users = User::all();
        Jadwal::factory(30)->create([
            'gereja_id' => fn () => $gerejas->random()->id,
            'pendeta_id' => fn () => $pendetas->random()->id,
            'user_id' => fn () => $users->random()->id,
        ]);
    }
}
