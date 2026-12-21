<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('rb_bidang', 80)->nullable()->index();
        });
        Schema::table('albums', function (Blueprint $table) {
            $table->string('jenis', 20)->default('foto')->index();
        });

        $pages = ['rb_zi' => ['RB/ZI', '<p>Reformasi Birokrasi dan Zona Integritas menjadi bagian dari upaya membangun tata kelola yang bersih, akuntabel, dan berorientasi pada pelayanan publik.</p><p>Jelajahi enam bidang perubahan, dokumentasi kegiatan, serta akses survei kepuasan melalui halaman ini.</p>']];
        foreach (config('rbzi.areas') as $slug => $area) {
            $pages['rb_'.str_replace('-', '_', $slug)] = [$area['title'], '<p>'.$area['summary'].'</p>'];
        }
        foreach (config('satuan') as $slug => $unit) {
            $pages['satuan_'.str_replace('-', '_', $slug)] = [$unit['name'], '<p>'.$unit['description'].' merupakan satuan di lingkungan Kodiklatal. Informasi lebih lanjut tersedia melalui profil resmi Kodiklatal.</p>'];
        }
        foreach ($pages as $key => [$title, $body]) {
            DB::table('pages')->insertOrIgnore(['key' => $key, 'judul' => $title, 'isi' => $body, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('albums', fn (Blueprint $table) => $table->dropColumn('jenis'));
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn('rb_bidang'));
        // Halaman yang sudah disunting admin tetap disimpan.
    }
};
