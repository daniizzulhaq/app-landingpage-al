<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Category;
use App\Models\Post;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Konten contoh agar tampilan tidak kosong.
 * Semua teks bertanda "Contoh" dan harus diganti/dihapus admin sebelum situs dipublikasikan.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Post::exists()) {
            return;
        }

        $categories = collect(['Pendidikan Militer', 'Latihan Dasar', 'Informasi Pendidikan', 'Pengabdian Masyarakat', 'Internal'])
            ->mapWithKeys(fn ($name) => [$name => Category::firstOrCreate(['name' => $name])->id]);

        $admin = User::where('email', 'admin@puslatdiksarmil.test')->first();
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->first();
        $unit = fn (string $slug) => Unit::where('slug', $slug)->value('id');

        $body = fn (string $topik) => '<p><em>Ini adalah konten contoh. Ganti dengan '.$topik.' resmi melalui panel admin.</em></p>'
            .'<p>Paragraf pembuka berisi ringkasan peristiwa: apa, siapa, kapan, dan di mana. Tuliskan informasi secara singkat, jelas, dan sesuai fakta.</p>'
            .'<h3>Rincian</h3><p>Paragraf berikutnya menjelaskan rincian kegiatan, pihak yang terlibat, serta pesan disiplin dan pengabdian prajurit yang ingin disampaikan kepada masyarakat.</p>'
            .'<ul><li>Poin informasi pertama</li><li>Poin informasi kedua</li><li>Poin informasi ketiga</li></ul>';

        $berita = [
            ['Contoh Berita: Pembinaan Disiplin Siswa Pendidikan Dasar Militer', 'Pendidikan Militer', 'sekolah-tamtama'],
            ['Contoh Berita: Latihan Dasar Keprajuritan Membentuk Mental Tangguh', 'Latihan Dasar', 'sekolah-bintara'],
            ['Contoh Berita: Pembinaan Administrasi Siswa Pendidikan Militer', 'Informasi Pendidikan', 'departemen-personel'],
            ['Contoh Berita: Pengabdian Prajurit Melalui Bakti Sosial', 'Pengabdian Masyarakat', 'sekolah-tamtama'],
            ['Contoh Berita: Pembinaan Mental dan Karakter Siswa', 'Pengabdian Masyarakat', 'sekolah-bintara'],
            ['Contoh Berita: Apel Kesiapan Pendidikan dan Latihan', 'Internal', 'departemen-operasi-pendidikan'],
            ['Contoh Siaran Pers: Imbauan Waspada Penipuan Daring', 'Pendidikan Militer', 'departemen-personel'],
        ];
        foreach ($berita as $i => [$judul, $cat, $slug]) {
            $this->post('berita', $judul, $categories[$cat], $unit($slug), $admin, $body('berita'), now()->subDays($i * 2 + 1));
        }

        $kegiatan = [
            ['Contoh Kegiatan: Latihan Baris Berbaris Siswa', 'Latihan Dasar', 'sekolah-bintara', 'Lapangan latihan (contoh)'],
            ['Contoh Kegiatan: Bakti Sosial Puslatdiksarmil untuk Warga', 'Pengabdian Masyarakat', 'sekolah-tamtama', 'Balai desa (contoh)'],
            ['Contoh Kegiatan: Pemeriksaan Kesehatan Personel', 'Internal', 'departemen-personel', 'Mako Puslatdiksarmil (contoh)'],
            ['Contoh Kegiatan: Latihan Ketahanan Fisik dan Mental', 'Pendidikan Militer', 'sekolah-tamtama', 'Lingkungan pendidikan (contoh)'],
        ];
        foreach ($kegiatan as $i => [$judul, $cat, $slug, $lokasi]) {
            $p = $this->post('kegiatan', $judul, $categories[$cat], $unit($slug), $admin, $body('laporan kegiatan'), now()->subDays($i * 3 + 1));
            $p->update(['lokasi' => $lokasi, 'tanggal_kegiatan' => now()->subDays($i * 3 + 1)->toDateString()]);
        }

        $pengumuman = [
            ['Contoh Pengumuman: Jadwal Pelayanan pada Hari Libur Nasional', true],
            ['Contoh Pengumuman: Penerimaan Anggota TNI Angkatan Laut (diisi admin)', false],
        ];
        foreach ($pengumuman as $i => [$judul, $penting]) {
            $p = $this->post('pengumuman', $judul, $categories['Informasi Pendidikan'], null, $admin, $body('pengumuman'), now()->subDays($i + 1));
            $p->update(['is_penting' => $penting]);
        }

        $edukasi = [
            ['Contoh Edukasi: Nilai Sapta Marga dan Sumpah Prajurit', 'Latihan Dasar', 'sekolah-bintara'],
            ['Contoh Edukasi: Disiplin dan Etika Prajurit TNI AL', 'Pendidikan Militer', 'sekolah-perwira'],
            ['Contoh Edukasi: Membangun Jiwa Korsa dalam Pendidikan', 'Pengabdian Masyarakat', 'sekolah-tamtama'],
        ];
        foreach ($edukasi as $i => [$judul, $cat, $slug]) {
            $this->post('edukasi', $judul, $categories[$cat], $unit($slug), $admin, $body('materi edukasi'), now()->subDays($i * 4 + 2));
        }

        // Contoh alur approval: satu konten pending dari Admin Unit.
        if ($operator) {
            Post::create([
                'type' => 'berita', 'unit_id' => $operator->unit_id, 'user_id' => $operator->id,
                'category_id' => $categories['Latihan Dasar'],
                'judul' => 'Contoh Berita Menunggu Persetujuan dari Admin Unit',
                'ringkasan' => 'Contoh konten berstatus pending untuk menguji menu Menunggu Approval.',
                'isi' => $body('berita'), 'status' => 'pending',
            ]);
        }

        Album::create([
            'unit_id' => null, 'user_id' => $admin?->id, 'judul' => 'Contoh Album Kegiatan',
            'deskripsi' => 'Album contoh. Unggah foto melalui panel admin.', 'tanggal' => now()->toDateString(),
            'status' => 'published', 'published_at' => now(), 'approved_by' => $admin?->id,
        ]);
    }

    private function post(string $type, string $judul, ?int $categoryId, ?int $unitId, ?User $admin, string $isi, $date): Post
    {
        return Post::create([
            'type' => $type,
            'unit_id' => $unitId,
            'user_id' => $admin?->id,
            'category_id' => $categoryId,
            'judul' => $judul,
            'ringkasan' => 'Ringkasan contoh. Ganti dengan ringkasan singkat 1–2 kalimat yang menjelaskan isi konten.',
            'isi' => $isi,
            'status' => 'published',
            'approved_by' => $admin?->id,
            'published_at' => $date,
            'views' => random_int(5, 300),
        ]);
    }
}
