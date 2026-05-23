<?php

use App\Models\Gereja;
use App\Models\Jadwal;
use App\Models\Pendeta;
use App\Models\User;
use App\UserRole;

describe('User Model', function () {
    it('can create user with admin role', function () {
        $admin = User::factory()->admin()->create();

        expect($admin->role)->toBe(UserRole::Admin)
            ->and($admin->isAdmin())->toBeTrue()
            ->and($admin->isOperator())->toBeFalse();
    });

    it('creates operator as default role', function () {
        $operator = User::factory()->create();

        expect($operator->role)->toBe(UserRole::Operator)
            ->and($operator->isOperator())->toBeTrue()
            ->and($operator->isAdmin())->toBeFalse();
    });

    it('has many jadwals', function () {
        $user = User::factory()->create();
        Jadwal::factory(3)->create(['user_id' => $user->id]);

        expect($user->jadwals)->toHaveCount(3);
    });
});

describe('Gereja Model', function () {
    it('can be created with factory', function () {
        $gereja = Gereja::factory()->create();

        expect($gereja->nama_gereja)->not->toBeEmpty()
            ->and($gereja->alamat)->not->toBeEmpty();
    });

    it('has many jadwals', function () {
        $gereja = Gereja::factory()->create();
        Jadwal::factory(2)->create(['gereja_id' => $gereja->id]);

        expect($gereja->jadwals)->toHaveCount(2);
    });
});

describe('Pendeta Model', function () {
    it('can be created with factory', function () {
        $pendeta = Pendeta::factory()->create();

        expect($pendeta->nama_pendeta)->toStartWith('Pdt.');
    });

    it('has many jadwals', function () {
        $pendeta = Pendeta::factory()->create();
        Jadwal::factory(2)->create(['pendeta_id' => $pendeta->id]);

        expect($pendeta->jadwals)->toHaveCount(2);
    });
});

describe('Jadwal Model', function () {
    it('can be created with factory', function () {
        $jadwal = Jadwal::factory()->create();

        expect($jadwal->nama_ibadah)->not->toBeEmpty()
            ->and($jadwal->tanggal)->toBeInstanceOf(\Carbon\CarbonInterface::class)
            ->and($jadwal->gereja_id)->not->toBeNull()
            ->and($jadwal->pendeta_id)->not->toBeNull()
            ->and($jadwal->user_id)->not->toBeNull();
    });

    it('belongs to gereja', function () {
        $jadwal = Jadwal::factory()->create();

        expect($jadwal->gereja)->toBeInstanceOf(Gereja::class);
    });

    it('belongs to pendeta', function () {
        $jadwal = Jadwal::factory()->create();

        expect($jadwal->pendeta)->toBeInstanceOf(Pendeta::class);
    });

    it('belongs to user', function () {
        $jadwal = Jadwal::factory()->create();

        expect($jadwal->user)->toBeInstanceOf(User::class);
    });
});
