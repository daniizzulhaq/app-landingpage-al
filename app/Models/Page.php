<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const KEYS = [
        'tentang_puslatdiksarmil' => 'Tentang Puslatdiksarmil Kodiklatal',
        'sejarah' => 'Sejarah',
        'visi_misi' => 'Visi dan Misi',
        'tugas_fungsi' => 'Tugas dan Fungsi',
        'lingkup_pendidikan' => 'Lingkup Pendidikan',
        'rb_zi' => 'Reformasi Birokrasi / Zona Integritas',
        'rb_manajemen_perubahan' => 'RB/ZI — Manajemen Perubahan',
        'rb_penataan_tata_laksana' => 'RB/ZI — Penataan Tata Laksana',
        'rb_penataan_manajemen_sdm' => 'RB/ZI — Penataan Manajemen SDM',
        'rb_penguatan_akuntabilitas' => 'RB/ZI — Penguatan Akuntabilitas',
        'rb_penguatan_pengawasan' => 'RB/ZI — Penguatan Pengawasan',
        'rb_peningkatan_kualitas_layanan_publik' => 'RB/ZI — Peningkatan Kualitas Layanan Publik',
        'satuan_kodikopsla' => 'Satuan — Kodikopsla',
        'satuan_kodikmar' => 'Satuan — Kodikmar',
        'satuan_kodikdukum' => 'Satuan — Kodikdukum',
        'satuan_puslatdiksarmil' => 'Satuan — Puslatdiksarmil',
        'satuan_satdik_1' => 'Satuan — Satdik 1',
        'satuan_satdik_2' => 'Satuan — Satdik 2',
        'satuan_satdik_3' => 'Satuan — Satdik 3',
        'satuan_satdik_4' => 'Satuan — Satdik 4',
    ];

    protected $fillable = ['key', 'judul', 'isi', 'gambar', 'icon_image', 'icon_size'];

    public function isRbziArea(): bool
    {
        return collect(array_keys(config('rbzi.areas')))
            ->contains(fn ($slug) => $this->key === 'rb_'.str_replace('-', '_', $slug));
    }

    public function rbziIconUrl(): string
    {
        return media_url($this->icon_image, 'img/zona-integritas.png');
    }

    public function rbziIconSize(): int
    {
        return max(80, min(240, (int) ($this->icon_size ?: 150)));
    }

    public static function byKey(string $key): ?self
    {
        return static::where('key', $key)->first();
    }

    public static function sambutanKomandanForDisplay(): self
    {
        $paragraphs = preg_split('/\R\s*\R/u', setting('welcome_text', config('homepage.welcome_text')));

        return new static([
            'key' => 'sambutan_komandan',
            'judul' => setting('welcome_title', config('homepage.welcome_title')),
            'isi' => collect($paragraphs)->map(fn ($text) => '<p>'.nl2br(e($text)).'</p>')->implode(''),
        ]);
    }

    public function forDisplay(): self
    {
        $page = clone $this;

        if ($page->key === 'sambutan_komandan' && (
            ! trim((string) $page->isi)
            || str_contains($page->isi, '(diisi admin)')
            || str_contains($page->isi, 'teks ini adalah contoh untuk demo')
        )) {
            $page->fill(static::sambutanKomandanForDisplay()->getAttributes());
        }

        return $page;
    }
}
