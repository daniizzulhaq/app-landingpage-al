<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Setting::put('site_name', 'PUSLATDIKSARMIL KODIKLATAL');
        Setting::put('site_tagline', 'Pusat Pelatihan dan Pendidikan Dasar Militer Kodiklatal');
        DB::table('pages')->where('key', 'tentang_tni_al')->update([
            'key' => 'tentang_puslatdiksarmil', 'judul' => 'Tentang Puslatdiksarmil Kodiklatal',
        ]);
        foreach (DB::table('sliders')->get() as $slide) {
            if (preg_match('/Kamtibmas|Polres|kepolisian|SIM|SKCK|110/i', $slide->judul.' '.$slide->subjudul)) {
                DB::table('sliders')->where('id', $slide->id)->update([
                    'judul' => 'Pendidikan, Latihan, dan Pengabdian',
                    'subjudul' => 'Informasi kegiatan Puslatdiksarmil Kodiklatal TNI Angkatan Laut.',
                    'link' => '/pelaporan-kegiatan',
                ]);
            }
        }
        Setting::flushCache();
        \Illuminate\Support\Facades\Cache::forget('sitemap.xml');
    }

    public function down(): void
    {
        // Identitas yang telah disesuaikan tetap dipertahankan.
    }
};
