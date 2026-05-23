<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGerejaRequest;
use App\Http\Requests\UpdateGerejaRequest;
use App\Models\Gereja;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GerejaController extends Controller
{
    /**
     * Tampilkan daftar semua gereja.
     */
    public function index(): Response
    {
        $gerejas = Gereja::withCount('jadwals')
            ->orderBy('nama_gereja')
            ->get();

        return Inertia::render('gereja/Index', [
            'gerejas' => $gerejas,
            'isAdmin' => auth()->user()?->isAdmin(),
        ]);
    }

    /**
     * Form tambah gereja — hanya admin (authorize di request).
     */
    public function create(): Response
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('gereja/Create');
    }

    /**
     * Simpan gereja baru.
     */
    public function store(StoreGerejaRequest $request): RedirectResponse
    {
        Gereja::create($request->validated());

        return to_route('gereja.index')->with('success', 'Data gereja berhasil ditambahkan.');
    }

    /**
     * Form edit gereja — hanya admin.
     */
    public function edit(Gereja $gereja): Response
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('gereja/Edit', [
            'gereja' => $gereja,
        ]);
    }

    /**
     * Update data gereja.
     */
    public function update(UpdateGerejaRequest $request, Gereja $gereja): RedirectResponse
    {
        $gereja->update($request->validated());

        return to_route('gereja.index')->with('success', 'Data gereja berhasil diperbarui.');
    }

    /**
     * Hapus gereja — hanya admin.
     */
    public function destroy(Gereja $gereja): RedirectResponse
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        $gereja->delete();

        return to_route('gereja.index')->with('success', 'Data gereja berhasil dihapus.');
    }
}
