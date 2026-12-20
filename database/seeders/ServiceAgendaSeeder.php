<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Service;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceAgendaSeeder extends Seeder
{
    private const P = '(diisi admin)';

    public function run(): void
    {
        $services = [
            ['Informasi Pendidikan Dasar Militer', 'bi-person-vcard', 'sekolah-bintara', 'Informasi umum pendidikan dan latihan dasar militer di Puslatdiksarmil.'],
            ['Informasi Administrasi Siswa', 'bi-file-earmark-check', 'departemen-personel', 'Informasi administrasi pendidikan bagi siswa dan keluarga.'],
            ['Kunjungan dan Koordinasi Satuan', 'bi-people', 'departemen-personel', 'Informasi koordinasi kunjungan melalui kontak resmi satuan.'],
            ['Informasi dan Dokumentasi Publik', 'bi-search', 'departemen-operasi-pendidikan', 'Akses informasi kegiatan, dokumentasi, dan permohonan informasi publik.'],
        ];

        foreach ($services as $i => [$nama, $ikon, $unit, $desk]) {
            Service::firstOrCreate(['nama' => $nama], [
                'ikon' => $ikon,
                'unit_id' => Unit::where('slug', $unit)->value('id'),
                'deskripsi' => $desk,
                'persyaratan' => "Persyaratan 1 ".self::P."\nPersyaratan 2 ".self::P."\nPersyaratan 3 ".self::P,
                'prosedur' => "Langkah 1 ".self::P."\nLangkah 2 ".self::P."\nLangkah 3 ".self::P,
                'biaya' => self::P,
                'jadwal' => self::P,
                'lokasi' => self::P,
                'urutan' => $i + 1,
            ]);
        }

        if (! Agenda::exists()) {
            $admin = User::where('email', 'admin@puslatdiksarmil.test')->first();
            $agendas = [
                ['Contoh Agenda: Latihan Dasar Militer Siswa', 'sekolah-bintara', 3, 'Lokasi '.self::P],
                ['Contoh Agenda: Pembinaan Karakter dan Jiwa Korsa', 'sekolah-tamtama', 7, 'Lokasi '.self::P],
                ['Contoh Agenda: Rapat Koordinasi Pendidikan', 'departemen-operasi-pendidikan', 12, 'Mako Puslatdiksarmil '.self::P],
                ['Contoh Agenda: Pembinaan Mental Prajurit', 'sekolah-perwira', -10, 'Lokasi '.self::P],
            ];
            foreach ($agendas as [$judul, $unit, $days, $lokasi]) {
                $mulai = now()->addDays($days)->setTime(9, 0);
                Agenda::create([
                    'unit_id' => Unit::where('slug', $unit)->value('id'),
                    'user_id' => $admin?->id,
                    'judul' => $judul,
                    'deskripsi' => 'Agenda contoh. Ganti dengan agenda resmi melalui panel admin.',
                    'lokasi' => $lokasi,
                    'mulai' => $mulai,
                    'selesai' => $mulai->copy()->setTime(12, 0),
                    'status' => 'published',
                    'published_at' => now(),
                    'approved_by' => $admin?->id,
                ]);
            }
        }
    }
}
