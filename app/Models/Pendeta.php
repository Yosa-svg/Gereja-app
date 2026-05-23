<?php

namespace App\Models;

use Database\Factories\PendetaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_pendeta', 'telepon', 'alamat'])]
class Pendeta extends Model
{
    /** @use HasFactory<PendetaFactory> */
    use HasFactory;

    /**
     * Relasi ke jadwal ibadah yang dipimpin pendeta ini.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
