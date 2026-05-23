<?php

namespace App\Models;

use Database\Factories\JadwalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'nama_ibadah',
    'tanggal',
    'jam',
    'nama_imam',
    'keterangan',
    'gereja_id',
    'pendeta_id',
    'user_id',
])]
class Jadwal extends Model
{
    /** @use HasFactory<JadwalFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Relasi ke gereja tempat ibadah berlangsung.
     */
    public function gereja(): BelongsTo
    {
        return $this->belongsTo(Gereja::class);
    }

    /**
     * Relasi ke pendeta yang memimpin ibadah.
     */
    public function pendeta(): BelongsTo
    {
        return $this->belongsTo(Pendeta::class);
    }

    /**
     * Relasi ke user yang membuat jadwal ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
