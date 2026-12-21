<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommanderHistory extends Model
{
    protected $fillable = ['nama', 'pangkat', 'jabatan', 'tahun_mulai', 'tahun_selesai', 'foto', 'keterangan', 'is_active'];

    protected function casts(): array
    {
        return ['tahun_mulai' => 'integer', 'tahun_selesai' => 'integer', 'is_active' => 'boolean'];
    }

    public function periodLabel(): string
    {
        if ($this->tahun_selesai === $this->tahun_mulai) {
            return (string) $this->tahun_mulai;
        }

        return $this->tahun_mulai.' – '.($this->tahun_selesai ?? 'Sekarang');
    }

    public function fotoUrl(): string
    {
        return media_url($this->foto, 'img/avatar.svg');
    }
}
