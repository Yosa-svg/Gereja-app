<?php

use App\Http\Controllers\GerejaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PendetaController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Jadwal — admin & operator bisa akses, hapus hanya admin (di-handle di controller)
    Route::resource('jadwal', JadwalController::class);

    // Gereja & Pendeta — akses index untuk semua, CUD hanya admin (di-handle di controller & request)
    Route::resource('gereja', GerejaController::class);
    Route::resource('pendeta', PendetaController::class);
});

require __DIR__.'/settings.php';
