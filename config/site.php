<?php

/*
|--------------------------------------------------------------------------
| Skema Pengaturan Situs
|--------------------------------------------------------------------------
| Daftar field yang muncul di menu Admin > Pengaturan dan disimpan di tabel
| settings (key/value). type: text, textarea, email, url, image, boolean.
*/

return [
    'settings' => [
        'Identitas' => [
            'site_name' => ['label' => 'Nama situs', 'type' => 'text', 'rules' => 'required|string|max:100'],
            'site_tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'site_motto' => ['label' => 'Motto', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'meta_description' => ['label' => 'Deskripsi situs (SEO)', 'type' => 'textarea', 'rules' => 'nullable|string|max:300'],
            'logo' => ['label' => 'Logo', 'type' => 'image'],
            'og_image' => ['label' => 'Gambar bagikan default (Open Graph)', 'type' => 'image'],
        ],
        'Beranda' => [
            'hero_image' => ['label' => 'Foto latar beranda', 'type' => 'image', 'help' => 'Gunakan foto mendatar. Kosongkan untuk memakai foto gedung bawaan.'],
            'hero_title' => ['label' => 'Judul utama beranda', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'hero_description' => ['label' => 'Deskripsi beranda', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
        ],
        'Mengenal Lebih Dekat (Beranda)' => [
            'about_image' => ['label' => 'Gambar bagian Mengenal Lebih Dekat', 'type' => 'image', 'help' => 'Jika tidak ada gambar khusus, bagian ini memakai logo situs. Mengganti gambar ini hanya mengubah bagian Mengenal Lebih Dekat.'],
            'about_name' => ['label' => 'Nama pada kartu gambar', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'about_full_name' => ['label' => 'Nama lengkap pada kartu gambar', 'type' => 'text', 'rules' => 'nullable|string|max:250'],
            'about_motto' => ['label' => 'Motto pada kartu gambar', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_eyebrow' => ['label' => 'Label kecil di atas judul', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            'about_title' => ['label' => 'Judul baris pertama', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_subtitle' => ['label' => 'Judul baris kedua', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_description' => ['label' => 'Deskripsi pengantar', 'type' => 'textarea', 'rules' => 'nullable|string|max:15000', 'rows' => 6, 'help' => 'Pisahkan paragraf dengan satu baris kosong.'],
            'about_value_1' => ['label' => 'Poin pertama', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_value_2' => ['label' => 'Poin kedua', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_value_3' => ['label' => 'Poin ketiga', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'about_button_label' => ['label' => 'Tulisan tombol', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'about_button_url' => ['label' => 'Tautan tombol (opsional)', 'type' => 'url', 'rules' => 'nullable|url:http,https|max:2000', 'help' => 'Masukkan alamat lengkap https://… atau kosongkan untuk membuka halaman Tentang Puslatdiksarmil.'],
        ],
        'Sambutan Komandan' => [
            'commander_photo' => ['label' => 'Foto Komandan', 'type' => 'image', 'help' => 'Gunakan foto tegak. Kosongkan untuk memakai foto Komandan bawaan.'],
            'commander_name' => ['label' => 'Nama lengkap Komandan', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'help' => 'Isi nama lengkap beserta gelar sesuai profil resmi.'],
            'commander_rank' => ['label' => 'Pangkat Komandan', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
            'commander_position' => ['label' => 'Jabatan Komandan', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'welcome_title' => ['label' => 'Judul sambutan', 'type' => 'text', 'rules' => 'nullable|string|max:150'],
            'welcome_text' => ['label' => 'Isi sambutan', 'type' => 'textarea', 'rules' => 'nullable|string|max:15000', 'rows' => 14, 'help' => 'Pisahkan paragraf dengan satu baris kosong. Sambutan ini tampil di beranda.'],
        ],
        'Kontak' => [
            'alamat' => ['label' => 'Alamat kantor', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
            'telepon' => ['label' => 'Telepon kantor', 'type' => 'text', 'rules' => 'nullable|string|max:50'],
            'whatsapp' => ['label' => 'Nomor WhatsApp layanan', 'type' => 'text', 'rules' => 'nullable|string|max:30', 'help' => 'Format 62xxxxxxxx (tanpa + atau spasi).'],
            'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:150'],
            'jam_pelayanan' => ['label' => 'Jam pelayanan', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
            'map_embed' => ['label' => 'Embed peta Google Maps', 'type' => 'textarea', 'rules' => 'nullable|string|max:3000', 'help' => 'Tempel kode <iframe> atau URL embed dari Google Maps > Bagikan > Sematkan peta.'],
            'map_link' => ['label' => 'Tautan Google Maps (petunjuk arah)', 'type' => 'url', 'rules' => 'nullable|url|max:1000'],
        ],
        'Media Sosial' => [
            'facebook' => ['label' => 'Facebook', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
            'instagram' => ['label' => 'Instagram', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
            'x' => ['label' => 'X (Twitter)', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
            'youtube' => ['label' => 'YouTube', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
            'tiktok' => ['label' => 'TikTok', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
        ],
        'Struktur & PPID' => [
            'bagan_struktur' => ['label' => 'Gambar bagan struktur organisasi', 'type' => 'image'],
            'ppid_standar_pelayanan' => ['label' => 'Standar pelayanan PPID', 'type' => 'editor', 'rules' => 'nullable|string|max:30000'],
        ],
        'RB/ZI' => [
            'rbzi_video_url' => ['label' => 'URL video pengantar RB/ZI (MP4/WebM)', 'type' => 'url', 'rules' => 'nullable|url:http,https|max:2000', 'help' => 'Gunakan URL berkas video, bukan halaman YouTube. Bawaan: video resmi Kodiklatal.'],
            'rbzi_video_poster' => ['label' => 'URL sampul video RB/ZI', 'type' => 'url', 'rules' => 'nullable|url:http,https|max:2000'],
            'rbzi_survey_title' => ['label' => 'Judul survei kepuasan', 'type' => 'text', 'rules' => 'nullable|string|max:200'],
            'rbzi_survey_url' => ['label' => 'URL formulir survei kepuasan', 'type' => 'url', 'rules' => 'nullable|url:http,https|max:2000', 'help' => 'Bawaan: formulir SKM Kodiklatal pada halaman referensi. Ganti dengan formulir satuan jika tersedia.'],
        ],
        'Sistem' => [
            'require_approval' => ['label' => 'Konten Admin Unit wajib disetujui Super Admin sebelum tampil', 'type' => 'boolean'],
        ],
    ],

    'social_icons' => [
        'facebook' => 'bi-facebook',
        'instagram' => 'bi-instagram',
        'x' => 'bi-twitter-x',
        'youtube' => 'bi-youtube',
        'tiktok' => 'bi-tiktok',
    ],
];
