<?php

namespace App\Models;

use Database\Factories\GerejaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_gereja', 'alamat', 'telepon'])]
class Gereja extends Model
{
    /** @use HasFactory<GerejaFactory> */
    use HasFactory;

    /**
     * Relasi ke jadwal ibadah di gereja ini.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
