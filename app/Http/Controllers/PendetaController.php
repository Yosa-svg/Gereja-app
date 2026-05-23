<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendetaRequest;
use App\Http\Requests\UpdatePendetaRequest;
use App\Models\Pendeta;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PendetaController extends Controller
{
    /**
     * Tampilkan daftar semua pendeta.
     */
    public function index(): Response
    {
        $pendetas = Pendeta::withCount('jadwals')
            ->orderBy('nama_pendeta')
            ->get();

        return Inertia::render('pendeta/Index', [
            'pendetas' => $pendetas,
            'isAdmin' => auth()->user()?->isAdmin(),
        ]);
    }

    /**
     * Form tambah pendeta — hanya admin.
     */
    public function create(): Response
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('pendeta/Create');
    }

    /**
     * Simpan pendeta baru.
     */
    public function store(StorePendetaRequest $request): RedirectResponse
    {
        Pendeta::create($request->validated());

        return to_route('pendeta.index')->with('success', 'Data pendeta berhasil ditambahkan.');
    }

    /**
     * Form edit pendeta — hanya admin.
     */
    public function edit(Pendeta $pendeta): Response
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('pendeta/Edit', [
            'pendeta' => $pendeta,
        ]);
    }

    /**
     * Update data pendeta.
     */
    public function update(UpdatePendetaRequest $request, Pendeta $pendeta): RedirectResponse
    {
        $pendeta->update($request->validated());

        return to_route('pendeta.index')->with('success', 'Data pendeta berhasil diperbarui.');
    }

    /**
     * Hapus pendeta — hanya admin.
     */
    public function destroy(Pendeta $pendeta): RedirectResponse
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403);
        }

        $pendeta->delete();

        return to_route('pendeta.index')->with('success', 'Data pendeta berhasil dihapus.');
    }
}
