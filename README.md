# Portal Puslatdiksarmil TNI Angkatan Laut

## Produk Unggulan

Menu publik **Produk Unggulan** (`/produk-unggulan`) menampilkan satu judul pokok produk unggulan dan foto sampul, diikuti **Kegiatan yang Dilaksanakan**. Setiap kegiatan memiliki satu foto, judul kegiatan, serta keterangan/rilis berita sendiri. Kegiatan ditampilkan berurutan ke bawah agar rilis panjang mudah dibaca, dengan ukuran teks 20 piksel pada desktop dan 18 piksel pada ponsel. Klik foto untuk memperbesar dan berpindah antar foto. Setiap produk unggulan memiliki tautan sendiri.

Super Admin mengelola konten melalui **Produk Unggulan → Tambah Produk Unggulan** (`/admin/featured-products`). Isi judul pokok pada kolom **Produk Unggulan**, pilih foto sampul, lalu klik **Tambah Kegiatan**. Setiap baris menyediakan satu unggahan foto, **Judul kegiatan** (maks. 200 karakter), dan **Keterangan kegiatan / rilis berita** (maks. 200.000 karakter, mendukung paragraf/baris baru). Klik lagi untuk menambahkan kegiatan berikutnya. Foto, judul, dan rilis kegiatan bisa diganti atau dihapus satu per satu. Mengganti sampul tidak mengubah kegiatan. **Rilis umum** bersifat opsional jika rilis sudah diisi pada kegiatan masing-masing. **Simpan Draf** dapat digunakan sebelum sampul/isi selesai. **Simpan & Tampilkan** mewajibkan sampul JPG/PNG/WebP (maks. 5 MB per foto) dan setidaknya satu keterangan/rilis kegiatan atau rilis umum. Konten draf disembunyikan dari halaman publik, pencarian, dan sitemap.

Setelah mengunggah perubahan ke hosting, jalankan `php artisan migrate --force` lalu `php artisan optimize:clear`. Migrasi `2026_12_21_000004_create_featured_products_table` menambahkan tabel produk unggulan, `2027_01_01_000001_add_fotos_to_featured_products_table` menambahkan galeri foto, `2027_01_01_000002_add_foto_captions_to_featured_products_table` menambahkan keterangan per foto, dan `2027_01_01_000003_add_foto_titles_to_featured_products_table` menambahkan judul per kegiatan. Foto, keterangan, dan rilis lama tetap tersimpan; judul kegiatan lama dapat dilengkapi melalui halaman ubah. Fitur ini tidak memerlukan pengisian seeder.

## RB/ZI, Profil, Satuan, dan Galeri

Susunan awal menu **Satuan** memuat **Unsur pembantu pimpinan**, **Unsur pelaksana pimpinan**, dan **Unsur pelayanan pimpinan**, masing-masing berisi empat satuan. Super Admin mengelola seluruh susunan melalui **Tampilan & Sistem → Menu Satuan** (`/admin/satuan-menu`): mengganti nama menu utama, nama kelompok dan submenu, menambah/menghapus kelompok maupun submenu, mengatur urutan dengan tombol Naik/Turun, menyembunyikan pilihan, serta memilih halaman satuan tujuan. Tekan **Simpan Menu** untuk menerapkan perubahan langsung di situs, breadcrumb, dan navigasi halaman satuan. Halaman tujuan tetap mengarah ke `/satuan-kerja/{slug}`.

Gunakan **Tambah Halaman Satuan** untuk membuat tujuan baru. **Ubah Isi Halaman** pada setiap submenu membuka pengaturan deskripsi, tugas pokok, layanan, foto, dan kontak satuan; data pejabat dikelola lewat **Pejabat**, dan kegiatan lewat **Kegiatan/Pelaporan Kegiatan Satuan**. Menghapus menu tidak menghapus konten satuan. Kelompok kosong dan tujuan halaman yang sudah dihapus tidak ditampilkan di situs. Pengaturan menu tersimpan dalam database; `config/satuan_navigation.php` hanya menjadi susunan awal saat belum ada pengaturan tersimpan. Fitur pengaturan menu tidak membutuhkan migrasi tambahan.

Setelah memperbarui kode di hosting, jalankan `php artisan optimize:clear` lalu `php artisan migrate --force`. Migrasi `2026_12_21_000006_add_satuan_submenu_units` dari penambahan submenu sebelumnya melengkapi unit yang belum ada dan menghubungkan pejabat yang belum memiliki unit; konten dan penugasan yang sudah ada tetap disimpan.

Jika migrasi RB/ZI di hosting pernah gagal dengan `foreach() argument must be of type array|object, null given`, unggah versi terbaru `database/migrations/2026_12_21_000001_add_rbzi_and_gallery_sections.php` beserta `config/rbzi.php` dan `config/satuan.php`. Jalankan `php artisan optimize:clear` sebelum `php artisan migrate --force`. Migrasi yang diperbaiki tidak bergantung pada cache konfigurasi dan dapat melanjutkan kolom yang sudah terbuat, tanpa menimpa konten halaman yang telah disunting admin.

Jalankan `php artisan migrate --force` dan `php artisan optimize:clear` setelah memperbarui kode. Menu **RB/ZI → Bidang** (`/bidang-rb/zi`) berisi video pengantar, enam bidang perubahan, berita, dan dokumen Zona Integritas. `/zona-integritas` mengarah ke halaman ini. **Survei Kepuasan** (`/survey`) membuka formulir SKM resmi Kodiklatal sesuai referensi; judul, tautan formulir, video MP4/WebM, dan sampulnya dapat diganti melalui **Pengaturan → RB/ZI**. Video bawaan menggunakan sumber daring Kodiklatal.

Pengantar dan enam bidang RB/ZI, profil satuan Kodiklatal, serta Visi & Misi, Tugas & Fungsi, dan Sejarah dapat disunting melalui **Halaman Statis**. Profil satuan baru berisi pengantar singkat dan tautan profil resmi; lengkapi isinya dengan materi resmi melalui admin. Pada **Berita/Kegiatan**, pilih **Bidang RB/ZI** untuk memasukkan publikasi ke bidang yang sesuai; pilihan **Publikasi Umum Zona Integritas** tampil pada halaman utama RB/ZI. Alur persetujuan dan jadwal publikasi tetap berlaku.

**Bidang & Ikon RB/ZI → Ubah** menyediakan unggahan ikon tersendiri (JPG/PNG/WebP, maks. 5 MB) dan ukuran 80–240 piksel per bidang, dengan ukuran awal 150 piksel. Ikon tampil besar dalam lingkaran navy di tengah atas kartu. Menghapus ikon mengembalikan logo Zona Integritas bawaan; gambar pendukung pada isi halaman tetap terpisah. Jalankan migrasi tambahan `2026_12_21_000002_add_rbzi_page_icons` melalui perintah migrasi biasa.

**Pengantar RB/ZI** (`/admin/rbzi`) menyatukan label kecil, judul, paragraf pengantar, video, dan sampul. Pilih tautan berkas MP4/WebM, video unggahan (maks. 50 MB sesuai batas server), atau sembunyikan video. Judul mendukung baris baru. HTML isi pengantar dibersihkan sebelum disimpan. Video dan sampul unggahan disimpan di disk publik dan dapat diganti/dihapus dari halaman yang sama.

**Komandan dari Masa ke Masa** dapat dibuka di samping Satuan Kerja pada navigasi Profil/Satuan (`/profil/komandan-dari-masa-ke-masa`). Super Admin menambahkan nama, pangkat, jabatan, foto, tahun mulai/akhir, serta keterangan melalui menu dengan nama yang sama. Kosongkan tahun akhir jika masih menjabat. Hanya entri yang diaktifkan tampil, diurutkan dari masa jabatan terbaru. Riwayat ini dikelola terpisah dari profil Komandan aktif pada beranda. Jalankan migrasi `2026_12_21_000003_create_commander_histories_table` melalui perintah migrasi biasa.

Pada **Foto, Penpas & Ucapan**, pilih jenis galeri saat mengunggah album. **Majalah Digital** dan **Dokumen RB/ZI** dikelola lewat dokumen publik dengan kategori masing-masing. Daftar baru menampilkan keadaan kosong sampai admin mengunggah konten. Menu Profil, Galeri, dan Satuan mengikuti susunan referensi Kodiklatal, dengan halaman lokal dan tautan sumber resmi pada setiap profil satuan.

## Pelaporan kegiatan satuan

Bagian beranda **Mengenal Lebih Dekat** dapat diubah oleh Super Admin melalui **Tampilan & Sistem → Pengaturan → Mengenal Lebih Dekat (Beranda)** (`/admin/settings#settings-mengenal-lebih-dekat-beranda`). Pengaturan mencakup gambar, nama/nama lengkap/motto pada kartu, label kecil, dua baris judul, deskripsi (pisahkan paragraf dengan baris kosong), tiga poin, serta tulisan dan tautan tombol. Klik **Simpan Pengaturan** untuk menampilkan perubahan di beranda. Gambar JPG/PNG/WebP maksimal 5 MB; menghapus gambar khusus mengembalikan logo situs. Teks kosong menggunakan tulisan bawaan, dan tautan kosong menuju halaman Tentang Puslatdiksarmil. Fitur ini memakai tabel pengaturan yang sudah ada dan tidak memerlukan migrasi atau seeder tambahan. Setelah mengunggah kode ke hosting, jalankan `php artisan optimize:clear` agar konfigurasi dan tampilan terbaru digunakan.

Tampilan publik menggunakan header putih, foto kapal TNI AL, biru laut dengan aksen emas, kartu konten, dan galeri berbentuk mosaik. Beranda menampilkan laporan satuan yang sudah tayang, berita, galeri, agenda, dan edukasi. Gaya publik berada di `public/css/naval.css`, panel admin di `public/css/naval-admin.css`. Foto hero `public/img/navy-martadinata.jpg` merupakan dokumentasi historis KRI Raden Eddy Martadinata pada RIMPAC 2024, karya Terrin Hartman / U.S. Navy berstatus domain publik. Sumber dan ketentuan penggunaan dicatat pada `public/img/navy-martadinata.LICENSE.txt`; kredit sumber juga tampil pada foto.

Jalankan `php artisan migrate --force` setelah memperbarui kode. Migrasi menambahkan tabel laporan, halaman Tentang TNI Angkatan Laut, serta identitas dan logo Puslatdiksarmil. Logo sumber tersedia sebagai `public/img/logo-puslatdiksarmil.png` dan otomatis digunakan pada situs, panel admin, favicon, serta gambar bagikan bawaan.

Admin satuan masuk ke **Pelaporan Kegiatan Satuan**, memilih jenis kegiatan, mengisi tanggal, lokasi, uraian, serta mengunggah foto/video atau tautan YouTube. **Simpan Draf** menyimpan tanpa publikasi; **Kirim untuk Persetujuan** meneruskan laporan ke Super Admin. Super Admin meninjau melalui **Menunggu Approval** atau daftar laporan, lalu menyetujui atau mengembalikan dengan catatan revisi. Pengaturan wajib persetujuan yang sudah ada tetap berlaku.

Laporan yang tayang dapat diakses di `/pelaporan-kegiatan`, dengan filter satuan, jenis kegiatan, dan dokumentasi. Foto otomatis muncul di `/galeri/foto`; video di `/galeri/video`. Konten draf, menunggu persetujuan, dikembalikan, atau dijadwalkan di masa depan tidak muncul di halaman publik. Isi Tentang dapat diubah melalui **Halaman Statis → Tentang TNI Angkatan Laut**.

Foto: JPG/PNG/WebP, maksimal 5 MB per foto dan 20 foto per laporan. Video: MP4/WebM, maksimal 50 MB, atau gunakan tautan YouTube. `public/.user.ini` menetapkan `upload_max_filesize=50M`, `post_max_size=192M`, dan `max_file_uploads=40` untuk hosting FPM/CGI. Batas total ini memberi ruang bagi 30 foto berita, gambar utama, lampiran, dan isi formulir. Untuk server lokal dengan batas yang sama, jalankan dari folder `public`: `php -d upload_max_filesize=50M -d post_max_size=192M -d max_file_uploads=40 -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php`.

Jika unggahan menampilkan **413 / PostTooLargeException**, total kiriman melampaui `post_max_size` PHP yang aktif; kompresi foto di aplikasi baru berjalan setelah unggahan diterima. Formulir admin menampilkan batas PHP yang sedang berlaku dan memeriksa ukuran/jumlah berkas sebelum kirim agar isian tetap terbuka. Jika kiriman masih ditolak oleh Laravel, halaman penjelasan tampil tanpa rincian kode/stack trace. Batas per kolom (misalnya foto maks. 5 MB) tetap berlaku meskipun batas hosting lebih besar.

Saat memperbarui hosting, ikut unggah berkas tersembunyi `.user.ini` ke direktori yang berisi `index.php` publik, termasuk jika isi `public/` dipindahkan ke `public_html`. Jika batas pada formulir masih lebih kecil, sesuaikan nilai yang sama melalui pengaturan PHP domain di panel hosting atau minta penyedia hosting menerapkannya. PHP-FPM/CGI dapat menyimpan cache `.user.ini` sekitar lima menit; `php artisan optimize:clear` tidak mengganti batas PHP. Batas dari web server/proxy juga harus cukup untuk kiriman yang diizinkan. Gunakan `APP_DEBUG=false` pada hosting produksi.

Bagian di bawah merupakan dokumentasi dasar aplikasi asal dan masih memuat contoh data Polres yang dapat disesuaikan lewat panel admin.

Website profil resmi **Polres Timor Tengah Selatan**: halaman publik model landing page + panel admin dengan alur persetujuan konten.

- Laravel 12 · PHP 8.2+ · MySQL/MariaDB · Blade
- Bootstrap 5.3 + Bootstrap Icons — aset lokal pada halaman publik, CDN pada admin; **tanpa npm/Vite**, siap untuk cPanel
- `spatie/laravel-permission` (role), `intervention/image` v4 (resize + kompres WebP), `mews/purifier` (pembersih HTML editor)
- Editor teks Quill 2 via CDN (tanpa API key)

---

## 1. Instalasi lokal

Kebutuhan: PHP 8.2+ dengan ekstensi `gd`, `fileinfo`, `pdo_mysql`, `mbstring`, `intl`; Composer; MySQL/MariaDB (mis. XAMPP).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong (contoh `polres_tts`, collation `utf8mb4_unicode_ci`), sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000 (publik) dan http://127.0.0.1:8000/admin (panel admin).

### Gambar demo (opsional)

Untuk presentasi/demo, isi logo + foto dummy (slider, thumbnail berita, galeri, album, foto unit):

```bash
php artisan db:seed --class=DemoMediaSeeder
php artisan db:seed --class=DemoProfileSeeder   # teks contoh profil, pimpinan, pejabat & unit (nama fiktif)
```

Logo diambil dari `database/seeders/assets/logo-polres-tts.png`; foto dummy diunduh dari [Lorem Picsum](https://picsum.photos) (foto Unsplash berlisensi bebas). **Ganti semua foto dummy dengan foto resmi sebelum situs dipublikasikan.** Foto pejabat sengaja tidak diisi foto orang acak.

### Akun bawaan (seeder)

| Role        | Email                             | Kata sandi |
|-------------|-----------------------------------|------------|
| Super Admin | `admin@polrestts.test`            | `password` |
| Admin Unit (Sat Lantas) | `operator.lantas@polrestts.test` | `password` |

> **Segera ganti kata sandi** kedua akun lewat menu *Ganti Kata Sandi* sebelum situs online.

### Menjalankan test

Buat database `polres_tts_test` lalu:

```bash
php artisan test
```

---

## 2. Deploy ke cPanel

### Melalui GitHub

Proyek ini memakai CSS/JS statis di `public/`, sehingga **tidak perlu `npm install` atau `npm run build`**. `.gitignore` mengizinkan aset `public/css`, `public/js`, `public/fonts`, `public/img`, dan `public/vendor` ikut ke GitHub; `public/build` juga diizinkan jika nantinya digunakan.

Jika folder proyek belum menjadi repository Git, jalankan:

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Setelah clone/pull repository ke hosting, jalankan `composer install --no-dev --optimize-autoloader`, buat `.env` dari `.env.example`, lalu ikuti pengaturan document root, database, dan perintah artisan di bawah. Hosting harus mendukung PHP 8.2+ dan database MySQL/MariaDB; GitHub Pages tidak menjalankan aplikasi Laravel ini.

File `.env`, dependensi PHP di `/vendor`, serta foto/dokumen unggahan di `storage/app/public` tidak ikut GitHub. Untuk memindahkan situs yang sudah berisi konten, pindahkan juga database dan isi `storage/app/public` secara terpisah, lalu buat ulang tautan `public/storage` di hosting. Jangan timpa `APP_KEY` yang sudah digunakan saat memperbarui situs.

Logo bawaan Polda NTT menggunakan `public/img/logo-polda-ntt.png` yang ikut Git. Pengaturan logo demo lama (`settings/logo-polres-tts.png`) otomatis menggunakan aset ini, sehingga tidak perlu menyalin ulang logo ke storage setelah pull. URL logo menyertakan versi isi file untuk memperbarui cache browser. Logo yang diunggah sendiri lewat Admin tetap digunakan. Setelah memperbarui kode di hosting, jalankan `php artisan optimize:clear` untuk membersihkan cache tampilan dan pengaturan.

Nama, pangkat, foto, dan sambutan bawaan Kapolres mengikuti referensi POLIRAN di `config/kapolres.php` dan `public/img/kapolres-tts.jpg`. Data kosong atau contoh demo otomatis memakai referensi tersebut pada beranda, Profil Pimpinan, dan Struktur Organisasi. Foto ikut Git sehingga tidak bergantung pada folder unggahan hosting. Profil dan sambutan resmi yang sudah diisi admin tetap dipakai.

### a. Siapkan file
Di komputer lokal (folder proyek):

```bash
composer install --no-dev --optimize-autoloader
```

Kompres seluruh folder proyek menjadi `.zip` **termasuk folder `vendor`** (kecuali `.env`, `node_modules`, `storage/logs/*`).

### b. Unggah
1. cPanel → **File Manager** → unggah zip ke folder di luar `public_html`, misalnya `/home/USER/polres-tts`, lalu Extract.
2. Arahkan web ke folder `public`. Pilih salah satu:
   - **Disarankan:** cPanel → *Domains* → ubah **Document Root** domain menjadi `/home/USER/polres-tts/public`.
   - **Jika document root tidak bisa diubah:** pindahkan **isi** folder `public/` ke `public_html/`, lalu edit `public_html/index.php`:
     ```php
     require __DIR__.'/../polres-tts/vendor/autoload.php';
     $app = require_once __DIR__.'/../polres-tts/bootstrap/app.php';
     ```
     (sesuaikan bagian `__DIR__.'/../polres-tts/...'` di semua baris yang merujuk `vendor`, `bootstrap`, dan `storage/framework/maintenance.php`).

### c. Database
1. cPanel → **MySQL® Databases**: buat database + user, beri user *ALL PRIVILEGES*.
2. Salin `.env.example` menjadi `.env` di folder proyek, isi:
   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.go.id
   DB_DATABASE=namauser_polres
   DB_USERNAME=namauser_dbuser
   DB_PASSWORD=********
   ```

### d. Perintah artisan
Jika cPanel menyediakan **Terminal** (atau SSH):

```bash
cd ~/polres-tts
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan versi PHP CLI ≥ 8.2 (cPanel → *MultiPHP Manager* / *Select PHP Version*; aktifkan ekstensi `gd`, `fileinfo`, `intl`, `pdo_mysql`). Jika perintah `php` di terminal masih versi lama, gunakan path lengkap, mis. `/opt/cpanel/ea-php82/root/usr/bin/php artisan ...`.

**Tanpa terminal:** jalankan migrate di komputer lokal, ekspor database lewat phpMyAdmin lokal, lalu impor ke phpMyAdmin hosting. Isi `APP_KEY` di `.env` dengan nilai dari `.env` lokal.

### e. `storage:link` tidak bisa dijalankan?
Sebagian hosting menonaktifkan fungsi `symlink()`. Buat symlink lewat cron sekali jalan (cPanel → *Cron Jobs*):

```
ln -s /home/USER/polres-tts/storage/app/public /home/USER/public_html/storage
```

Hapus cron setelah symlink terbentuk. Foto upload harus bisa diakses di `https://domain/storage/...`.

### f. Izin folder
`storage/` dan `bootstrap/cache/` harus dapat ditulis (umumnya 755 untuk folder, 644 untuk file).

### g. Setelah online
- Login `/admin` → ganti kata sandi akun bawaan, hapus akun operator contoh bila tidak dipakai.
- `robots.txt` hanya mengizinkan indeks bila `APP_ENV=production`. Daftarkan `https://domain/sitemap.xml` ke Google Search Console.
- Setiap memperbarui kode: unggah file baru, lalu `php artisan migrate --force` dan `php artisan optimize:clear && php artisan optimize`.

---

## 3. Peran & alur kerja

| Peran | Hak akses |
|---|---|
| **Super Admin** (Sie Humas/TIK) | Semua menu, menyetujui konten, kelola pengguna, unit, pejabat, layanan, PPID, pengaturan. Konten buatannya langsung tayang. |
| **Admin Unit** (operator bag/sat/sie/polsek) | Hanya data unitnya: Berita, Kegiatan, Edukasi, Album, Agenda, Profil Unit. Pilihan unit terkunci. Tidak bisa membuat Pengumuman. |
| Pengunjung | Halaman publik, tanpa login. |

Pembatasan memakai **Policy + middleware** (bukan sekadar menyembunyikan menu).

**Alur approval** (Berita/Kegiatan/Edukasi/Pengumuman, Album, Agenda):
`Simpan Draft` → `Kirim untuk Persetujuan` (pending) → Super Admin **Setujui** (tayang) atau **Kembalikan** + catatan revisi → Admin Unit memperbaiki dan mengirim ulang.
Jika *Pengaturan → Sistem → wajib persetujuan* dimatikan, konten Admin Unit langsung tayang.

---

## 4. Struktur penting

```
app/Http/Controllers/Admin   Panel admin
app/Http/Controllers/Site    Halaman publik, pencarian, sitemap
app/Http/Requests            Validasi semua form (Form Request)
app/Policies                 Pembatasan akses per unit
app/Services/ImageService    Resize 1600px + thumbnail 600px (WebP)
app/Services/ContentWorkflow Alur draft/pending/published/rejected
config/site.php              Daftar field menu Pengaturan
resources/views/layouts      layouts/public & layouts/admin
public/css, public/js        CSS/JS statis (tanpa build)
public/css/theme.css         Identitas visual bersama dan bagian khusus beranda
public/css/pages.css         Tampilan halaman publik selain beranda
public/vendor                Bootstrap 5.3.8 + Bootstrap Icons 1.13.2 untuk halaman publik
public/fonts                 Plus Jakarta Sans lokal untuk seluruh halaman publik (lisensi disertakan)
```

## 5. Keamanan

- CSRF aktif di semua form; login dibatasi 5 percobaan/menit; form PPID dibatasi 3 kiriman/menit + honeypot.
- Upload dibatasi tipe (jpg, png, webp, pdf) dan ukuran (gambar 5 MB, berkas 10 MB); gambar diproses ulang (metadata EXIF hilang).
- Isi editor dibersihkan HTML Purifier sebelum disimpan; embed peta hanya menerima URL Google Maps.
