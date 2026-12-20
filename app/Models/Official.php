<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Official extends Model
{
    public const LEVELS = [
        'komandan' => 'Komandan',
        'wadan' => 'Wakil Komandan',
        'pejabat' => 'Pejabat Utama / Kepala Unit',
    ];

    protected $fillable = ['unit_id', 'nama', 'pangkat', 'jabatan', 'level', 'foto', 'tugas', 'urutan'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function namaLengkap(): string
    {
        if (str_contains((string) $this->nama, '(diisi admin)')) {
            return '';
        }

        return trim(($this->pangkat ? $this->pangkat.' ' : '').$this->nama);
    }

    public static function komandanForDisplay(): self
    {
        return (static::where('level', 'komandan')->orderBy('urutan')->first()
            ?? new static(['level' => 'komandan']))->forDisplay();
    }

    public function forDisplay(): self
    {
        $official = clone $this;

        if ($official->level === 'komandan' && (
            ! trim((string) $official->nama)
            || str_contains($official->nama, '(diisi admin)')
            || str_starts_with($official->nama, 'Contoh Nama Komandan')
        )) {
            $official->fill([
                'nama' => setting('commander_name', config('homepage.commander_name')),
                'pangkat' => setting('commander_rank', config('homepage.commander_rank')),
                'jabatan' => setting('commander_position', config('homepage.commander_position')),
                'tugas' => null,
            ]);
        }

        return $official;
    }

    public function fotoUrl(): string
    {
        return media_url($this->foto, $this->level === 'komandan' ? config('homepage.commander_photo') : 'img/avatar.svg');
    }
}
