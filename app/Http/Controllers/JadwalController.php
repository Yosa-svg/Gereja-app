<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJadwalRequest;
use App\Http\Requests\UpdateJadwalRequest;
use App\Models\Gereja;
use App\Models\Jadwal;
use App\Models\Pendeta;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JadwalController extends Controller
{
    /**
     * Tampilkan daftar semua jadwal ibadah.
     */
    public function index(): Response
    {
        $jadwals = Jadwal::with(['gereja', 'pendeta', 'user'])
            ->latest('tanggal')
            ->get()
            ->map(fn (Jadwal $jadwal) => [
                'id' => $jadwal->id,
                'nama_ibadah' => $jadwal->nama_ibadah,
                'tanggal' => $jadwal->tanggal->format('Y-m-d'),
                'tanggal_formatted' => $jadwal->tanggal->translatedFormat('d M Y'),
                'jam' => $jadwal->jam,
                'nama_imam' => $jadwal->nama_imam,
                'keterangan' => $jadwal->keterangan,
                'gereja' => ['id' => $jadwal->gereja->id, 'nama_gereja' => $jadwal->gereja->nama_gereja],
                'pendeta' => ['id' => $jadwal->pendeta->id, 'nama_pendeta' => $jadwal->pendeta->nama_pendeta],
                'user' => ['id' => $jadwal->user->id, 'name' => $jadwal->user->name],
            ]);

        return Inertia::render('jadwal/Index', [
            'jadwals' => $jadwals,
            'canDelete' => auth()->user()?->isAdmin(),
        ]);
    }

    /**
     * Tampilkan form buat jadwal baru.
     */
    public function create(): Response
    {
        return Inertia::render('jadwal/Create', [
            'gerejas' => Gereja::orderBy('nama_gereja')->get(['id', 'nama_gereja']),
            'pendetas' => Pendeta::orderBy('nama_pendeta')->get(['id', 'nama_pendeta']),
        ]);
    }

    /**
     * Simpan jadwal baru ke database.
     */
    public function store(StoreJadwalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        Jadwal::create($validated);

        return to_route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail jadwal.
     */
    public function show(Jadwal $jadwal): Response
    {
        $jadwal->load(['gereja', 'pendeta', 'user']);

        return Inertia::render('jadwal/Show', [
            'jadwal' => [
                'id' => $jadwal->id,
                'nama_ibadah' => $jadwal->nama_ibadah,
                'tanggal' => $jadwal->tanggal->format('Y-m-d'),
                'tanggal_formatted' => $jadwal->tanggal->translatedFormat('d M Y'),
                'jam' => $jadwal->jam,
                'nama_imam' => $jadwal->nama_imam,
                'keterangan' => $jadwal->keterangan,
                'gereja' => $jadwal->gereja,
                'pendeta' => $jadwal->pendeta,
                'user' => ['name' => $jadwal->user->name],
            ],
            'canDelete' => auth()->user()?->isAdmin(),
        ]);
    }

    /**
     * Tampilkan form edit jadwal.
     */
    public function edit(Jadwal $jadwal): Response
    {
        return Inertia::render('jadwal/Edit', [
            'jadwal' => [
                'id' => $jadwal->id,
                'nama_ibadah' => $jadwal->nama_ibadah,
                'tanggal' => $jadwal->tanggal->format('Y-m-d'),
                'jam' => substr($jadwal->jam, 0, 5),
                'nama_imam' => $jadwal->nama_imam,
                'keterangan' => $jadwal->keterangan,
                'gereja_id' => $jadwal->gereja_id,
                'pendeta_id' => $jadwal->pendeta_id,
            ],
            'gerejas' => Gereja::orderBy('nama_gereja')->get(['id', 'nama_gereja']),
            'pendetas' => Pendeta::orderBy('nama_pendeta')->get(['id', 'nama_pendeta']),
        ]);
    }

    /**
     * Update data jadwal.
     */
    public function update(UpdateJadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return to_route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Hapus jadwal — hanya admin.
     */
    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus jadwal.');
        }

        $jadwal->delete();

        return to_route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
