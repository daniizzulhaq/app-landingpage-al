<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL retains successful ALTER TABLE statements if a later step fails.
        // Check each column so a failed hosting migration can safely be retried.
        if (! Schema::hasColumn('posts', 'rb_bidang')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->string('rb_bidang', 80)->nullable()->index();
            });
        }
        if (! Schema::hasColumn('albums', 'jenis')) {
            Schema::table('albums', function (Blueprint $table) {
                $table->string('jenis', 20)->default('foto')->index();
            });
        }

        // Keep the initial content in the migration itself. A previously cached
        // configuration may not contain the new rbzi.php and satuan.php files.
        $areas = [
            'manajemen-perubahan' => ['Manajemen Perubahan', 'Membangun pola pikir, budaya kerja, dan komitmen perubahan menuju pelayanan yang berintegritas.'],
            'penataan-tata-laksana' => ['Penataan Tata Laksana', 'Menata proses kerja dan prosedur pelayanan agar lebih efektif, efisien, dan transparan.'],
            'penataan-manajemen-sdm' => ['Penataan Manajemen SDM', 'Mendukung pengelolaan sumber daya manusia yang profesional, kompeten, dan berintegritas.'],
            'penguatan-akuntabilitas' => ['Penguatan Akuntabilitas', 'Mendorong perencanaan, pengukuran, dan pelaporan kinerja yang dapat dipertanggungjawabkan.'],
            'penguatan-pengawasan' => ['Penguatan Pengawasan', 'Memperkuat pengawasan, pencegahan penyimpangan, dan tindak lanjut pengaduan masyarakat.'],
            'peningkatan-kualitas-layanan-publik' => ['Peningkatan Kualitas Layanan Publik', 'Meningkatkan mutu layanan dan membuka ruang masukan bagi masyarakat.'],
        ];
        $units = [
            'kodikopsla' => ['Kodikopsla', 'Komando Pendidikan Operasi Laut'],
            'kodikmar' => ['Kodikmar', 'Komando Pendidikan Marinir'],
            'kodikdukum' => ['Kodikdukum', 'Komando Pendidikan Dukungan Umum'],
            'puslatdiksarmil' => ['Puslatdiksarmil', 'Pusat Latihan Pendidikan Dasar Militer'],
            'satdik-1' => ['Satdik 1', 'Satuan Pendidikan 1'],
            'satdik-2' => ['Satdik 2', 'Satuan Pendidikan 2'],
            'satdik-3' => ['Satdik 3', 'Satuan Pendidikan 3'],
            'satdik-4' => ['Satdik 4', 'Satuan Pendidikan 4'],
        ];

        $pages = ['rb_zi' => ['RB/ZI', '<p>Reformasi Birokrasi dan Zona Integritas menjadi bagian dari upaya membangun tata kelola yang bersih, akuntabel, dan berorientasi pada pelayanan publik.</p><p>Jelajahi enam bidang perubahan, dokumentasi kegiatan, serta akses survei kepuasan melalui halaman ini.</p>']];
        foreach ($areas as $slug => [$title, $summary]) {
            $pages['rb_'.str_replace('-', '_', $slug)] = [$title, '<p>'.$summary.'</p>'];
        }
        foreach ($units as $slug => [$name, $description]) {
            $pages['satuan_'.str_replace('-', '_', $slug)] = [$name, '<p>'.$description.' merupakan satuan di lingkungan Kodiklatal. Informasi lebih lanjut tersedia melalui profil resmi Kodiklatal.</p>'];
        }
        foreach ($pages as $key => [$title, $body]) {
            DB::table('pages')->insertOrIgnore(['key' => $key, 'judul' => $title, 'isi' => $body, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('albums', 'jenis')) {
            Schema::table('albums', fn (Blueprint $table) => $table->dropColumn('jenis'));
        }
        if (Schema::hasColumn('posts', 'rb_bidang')) {
            Schema::table('posts', fn (Blueprint $table) => $table->dropColumn('rb_bidang'));
        }
        // Halaman yang sudah disunting admin tetap disimpan.
    }
};
