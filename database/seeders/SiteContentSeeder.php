<?php

namespace Database\Seeders;

use App\Models\ComplaintChannel;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    private const P = '(diisi admin)';

    public function run(): void
    {
        $settings = [
            'site_name' => 'PUSLATDIKSARMIL KODIKLATAL',
            'site_tagline' => 'Pusat Pelatihan dan Pendidikan Dasar Militer Kodiklatal',
            'site_motto' => 'Krida Wira Satya',
            'meta_description' => 'Portal Puslatdiksarmil TNI Angkatan Laut: informasi satuan, pelaporan kegiatan, galeri foto, dan video untuk publik.',
            'logo' => 'img/logo-puslatdiksarmil.png',
            'alamat' => 'Alamat kantor '.self::P,
            'telepon' => null,
            'whatsapp' => null,
            'email' => null,
            'jam_pelayanan' => 'Jam pelayanan '.self::P,
            'require_approval' => '1',
            'ppid_standar_pelayanan' => '<p>Standar pelayanan PPID '.self::P.'.</p>',
        ];
        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (Page::KEYS as $key => $judul) {
            Page::firstOrCreate(['key' => $key], [
                'judul' => $judul,
                'isi' => config('naval.pages.'.$key.'.isi'),
            ]);
        }

        if (! ComplaintChannel::exists()) {
            ComplaintChannel::create([
                'nama' => 'Kontak Puslatdiksarmil',
                'deskripsi' => 'Pertanyaan dan masukan melalui kontak resmi satuan.',
                'url' => '/kontak',
                'ikon' => 'bi-telephone',
                'urutan' => 1,
            ]);
            ComplaintChannel::create([
                'nama' => 'Kanal pengaduan resmi 1',
                'deskripsi' => 'Nama, deskripsi, dan tautan kanal '.self::P.'.',
                'url' => null,
                'ikon' => 'bi-globe',
                'urutan' => 2,
            ]);
            ComplaintChannel::create([
                'nama' => 'Kanal pengaduan resmi 2',
                'deskripsi' => 'Nama, deskripsi, dan tautan kanal '.self::P.'.',
                'url' => null,
                'ikon' => 'bi-whatsapp',
                'urutan' => 3,
            ]);
        }

        if (! Faq::exists()) {
            $faqs = config('naval.faqs');
            foreach ($faqs as $i => [$q, $a]) {
                Faq::create(['pertanyaan' => $q, 'jawaban' => $a, 'urutan' => $i + 1]);
            }
        }
    }
}
