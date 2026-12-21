<?php

namespace App\Http\Requests\Admin;

class CommanderHistoryRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'pangkat' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:150'],
            'tahun_mulai' => ['required', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'tahun_selesai' => ['nullable', 'integer', 'gte:tahun_mulai', 'max:'.(now()->year + 1)],
            'foto' => ['nullable', ...self::IMAGE],
            'hapus_foto' => ['nullable', 'boolean'],
            'keterangan' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['tahun_mulai' => 'tahun mulai menjabat', 'tahun_selesai' => 'tahun akhir menjabat'];
    }
}
