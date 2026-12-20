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
    ];

    protected $fillable = ['key', 'judul', 'isi', 'gambar'];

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
