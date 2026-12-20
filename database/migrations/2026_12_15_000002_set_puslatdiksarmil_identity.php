<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            'site_name' => 'Puslatdiksarmil',
            'site_tagline' => 'Pusat Pelatihan dan Pendidikan Dasar Militer',
            'site_motto' => 'Krida Wira Satya',
            'meta_description' => 'Portal Puslatdiksarmil TNI Angkatan Laut: informasi satuan, pelaporan kegiatan, galeri foto, dan video untuk publik.',
            'logo' => 'img/logo-puslatdiksarmil.png',
        ];
        foreach ($defaults as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now()]);
        }
        DB::table('pages')->insertOrIgnore([
            'key' => 'tentang_tni_al', 'judul' => 'Tentang TNI Angkatan Laut',
            'isi' => '<p>Puslatdiksarmil (Pusat Pelatihan dan Pendidikan Dasar Militer) merupakan satuan TNI Angkatan Laut. Portal ini menyediakan informasi kegiatan satuan serta dokumentasi pengabdian kepada masyarakat.</p><p>Publikasi meliputi kegiatan latihan, teritorial, pembinaan anggota, kerja sama, pelayanan kesehatan, kemanusiaan, dan Jalasenastri. Masyarakat dapat mengakses laporan kegiatan yang telah dipublikasikan dalam bentuk foto atau video.</p>',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        \App\Models\Setting::flushCache();
    }

    public function down(): void
    {
        // Identitas dan halaman yang sudah dapat diedit admin tetap dipertahankan.
    }
};
