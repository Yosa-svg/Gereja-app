<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalRequest extends FormRequest
{
    /**
     * Admin atau operator bisa edit jadwal.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_ibadah' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'nama_imam' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'gereja_id' => ['required', 'exists:gerejas,id'],
            'pendeta_id' => ['required', 'exists:pendetas,id'],
        ];
    }
}
