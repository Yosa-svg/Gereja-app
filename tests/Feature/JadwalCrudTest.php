<?php

use App\Models\Gereja;
use App\Models\Jadwal;
use App\Models\Pendeta;
use App\Models\User;
use App\UserRole;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->operator = User::factory()->create(); // default operator
    $this->gereja = Gereja::factory()->create();
    $this->pendeta = Pendeta::factory()->create();
});

describe('Jadwal Index', function () {
    it('menampilkan halaman jadwal untuk user login', function () {
        $this->actingAs($this->admin)
            ->get('/jadwal')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('jadwal/Index'));
    });

    it('redirect ke login jika belum login', function () {
        $this->get('/jadwal')->assertRedirect('/login');
    });
});

describe('Admin CRUD Jadwal', function () {
    it('dapat membuat jadwal baru', function () {
        $this->actingAs($this->admin)
            ->post('/jadwal', [
                'nama_ibadah' => 'Ibadah Minggu Pagi',
                'tanggal' => '2026-06-01',
                'jam' => '09:00',
                'gereja_id' => $this->gereja->id,
                'pendeta_id' => $this->pendeta->id,
            ])
            ->assertRedirect('/jadwal');

        expect(Jadwal::where('nama_ibadah', 'Ibadah Minggu Pagi')->exists())->toBeTrue();
    });

    it('dapat mengedit jadwal', function () {
        $jadwal = Jadwal::factory()->create([
            'gereja_id' => $this->gereja->id,
            'pendeta_id' => $this->pendeta->id,
            'user_id' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->put("/jadwal/{$jadwal->id}", [
                'nama_ibadah' => 'Ibadah Paskah',
                'tanggal' => '2026-06-01',
                'jam' => '09:00',
                'gereja_id' => $this->gereja->id,
                'pendeta_id' => $this->pendeta->id,
            ])
            ->assertRedirect('/jadwal');

        expect($jadwal->fresh()->nama_ibadah)->toBe('Ibadah Paskah');
    });

    it('dapat menghapus jadwal', function () {
        $jadwal = Jadwal::factory()->create([
            'gereja_id' => $this->gereja->id,
            'pendeta_id' => $this->pendeta->id,
            'user_id' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)
            ->delete("/jadwal/{$jadwal->id}")
            ->assertRedirect('/jadwal');

        expect(Jadwal::find($jadwal->id))->toBeNull();
    });
});

describe('Operator CRUD Jadwal', function () {
    it('dapat membuat jadwal baru', function () {
        $this->actingAs($this->operator)
            ->post('/jadwal', [
                'nama_ibadah' => 'Ibadah Pemuda',
                'tanggal' => '2026-06-02',
                'jam' => '17:00',
                'gereja_id' => $this->gereja->id,
                'pendeta_id' => $this->pendeta->id,
            ])
            ->assertRedirect('/jadwal');

        expect(Jadwal::where('nama_ibadah', 'Ibadah Pemuda')->exists())->toBeTrue();
    });

    it('dapat mengedit jadwal', function () {
        $jadwal = Jadwal::factory()->create([
            'gereja_id' => $this->gereja->id,
            'pendeta_id' => $this->pendeta->id,
            'user_id' => $this->operator->id,
        ]);

        $this->actingAs($this->operator)
            ->put("/jadwal/{$jadwal->id}", [
                'nama_ibadah' => 'Ibadah Wanita',
                'tanggal' => '2026-06-02',
                'jam' => '17:00',
                'gereja_id' => $this->gereja->id,
                'pendeta_id' => $this->pendeta->id,
            ])
            ->assertRedirect('/jadwal');

        expect($jadwal->fresh()->nama_ibadah)->toBe('Ibadah Wanita');
    });

    it('tidak dapat menghapus jadwal', function () {
        $jadwal = Jadwal::factory()->create([
            'gereja_id' => $this->gereja->id,
            'pendeta_id' => $this->pendeta->id,
            'user_id' => $this->operator->id,
        ]);

        $this->actingAs($this->operator)
            ->delete("/jadwal/{$jadwal->id}")
            ->assertForbidden();

        expect(Jadwal::find($jadwal->id))->not->toBeNull();
    });
});

describe('Admin CRUD Gereja', function () {
    it('dapat membuat gereja baru', function () {
        $this->actingAs($this->admin)
            ->post('/gereja', [
                'nama_gereja' => 'HKBP Cawang',
                'alamat' => 'Jl. Cawang No.1 Jakarta',
                'telepon' => '021-1234567',
            ])
            ->assertRedirect('/gereja');

        expect(Gereja::where('nama_gereja', 'HKBP Cawang')->exists())->toBeTrue();
    });

    it('dapat menghapus gereja', function () {
        $gereja = Gereja::factory()->create();

        $this->actingAs($this->admin)
            ->delete("/gereja/{$gereja->id}")
            ->assertRedirect('/gereja');

        expect(Gereja::find($gereja->id))->toBeNull();
    });
});

describe('Operator tidak dapat kelola Gereja & Pendeta', function () {
    it('tidak dapat membuat gereja', function () {
        $this->actingAs($this->operator)
            ->post('/gereja', [
                'nama_gereja' => 'Gereja Baru',
                'alamat' => 'Jl. Test',
            ])
            ->assertForbidden();
    });

    it('tidak dapat membuat pendeta', function () {
        $this->actingAs($this->operator)
            ->post('/pendeta', [
                'nama_pendeta' => 'Pdt. Test',
            ])
            ->assertForbidden();
    });
});
