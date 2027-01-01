@extends('layouts.public')
@section('description', 'Puslatdiksarmil TNI Angkatan Laut. Informasi kesatuan, kegiatan prajurit, dokumentasi pengabdian, dan keterbukaan informasi publik.')
@php
    $heroImage = media_url(setting('hero_image'), config('homepage.hero_image'));
    $commanderPhoto = media_url(setting('commander_photo'), config('homepage.commander_photo'));
    $commanderName = trim(setting('commander_rank', '').' '.setting('commander_name', ''));
    $commanderPosition = setting('commander_position', config('homepage.commander_position'));
    $aboutImage = media_url(setting('about_image'), site_logo_url());
@endphp
@push('meta')
<link rel="preload" as="image" href="{{ $heroImage }}">
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'GovernmentOrganization', 'name' => setting('site_tagline'), 'alternateName' => setting('site_name'), 'url' => route('home'), 'logo' => site_logo_url()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
    <section class="fleet-hero" aria-labelledby="hero-title">
        <img class="fleet-hero-photo" src="{{ $heroImage }}" alt="Lingkungan Puslatdiksarmil TNI Angkatan Laut" width="1920" height="1280" fetchpriority="high">
        <div class="fleet-hero-shade" aria-hidden="true"></div>
        <div class="fleet-hero-content">
            <span class="fleet-eyebrow"><span class="fleet-rule"></span>PUSLATDIKSARMIL KODIKLATAL</span>
            <h1 id="hero-title">{{ setting('hero_title', config('homepage.hero_title')) }}</h1>
            <p>{{ setting('hero_description', config('homepage.hero_description')) }}</p>
            <div class="fleet-actions"><a href="{{ route('site.reports.index') }}" class="fleet-button primary">Jelajahi kegiatan</a><a href="{{ route('site.about') }}" class="fleet-button glass">Mengenal kesatuan</a></div>
        </div>
        <div class="fleet-hero-signature"><img src="{{ site_logo_url() }}" width="58" height="60" alt=""><div><span>SEMANGAT PENGABDIAN</span><strong>Krida Wira Satya</strong></div></div>
    </section>

    <div class="container fleet-access-wrap"><nav class="fleet-access" aria-label="Akses cepat">
        <a href="{{ route('site.reports.index') }}"><span class="fleet-access-icon"><i class="bi bi-clipboard-data" aria-hidden="true"></i></span><span><strong>Kegiatan satuan</strong></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        <a href="{{ route('site.gallery.photos') }}"><span class="fleet-access-icon"><i class="bi bi-images" aria-hidden="true"></i></span><span><strong>Galeri foto</strong></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        <a href="{{ route('site.gallery.videos') }}"><span class="fleet-access-icon"><i class="bi bi-play-circle" aria-hidden="true"></i></span><span><strong>Galeri video</strong></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        <a href="{{ route('site.ppid') }}"><span class="fleet-access-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span><span><strong>Informasi publik</strong></span><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
    </nav></div>

    @if ($announcements->isNotEmpty())
        <aside class="fleet-notice container" aria-label="Pengumuman"><span><i class="bi bi-megaphone" aria-hidden="true"></i> PENGUMUMAN</span><a href="{{ $announcements->first()->url() }}">{{ $announcements->first()->judul }}</a><a href="{{ route('site.posts.index', 'pengumuman') }}" class="fleet-notice-all">Lihat semua</a></aside>
    @endif

    <section class="fleet-section fleet-welcome" aria-labelledby="welcome-title">
        <div class="container fleet-welcome-layout">
            <figure class="fleet-commander">
                <div class="fleet-commander-photo"><img src="{{ $commanderPhoto }}" alt="Foto {{ $commanderPosition }}" width="900" height="1350" loading="lazy"></div>
                <figcaption>
                    @if ($commanderName)<strong>{{ $commanderName }}</strong>@endif
                    <span>{{ $commanderPosition }}</span>
                </figcaption>
            </figure>
            <div class="fleet-welcome-content">
                <span class="fleet-eyebrow">PUSLATDIKSARMIL · TNI ANGKATAN LAUT</span>
                <h2 id="welcome-title">{{ setting('welcome_title', config('homepage.welcome_title')) }}</h2>
                <span class="fleet-welcome-rule" aria-hidden="true"></span>
                <div class="fleet-welcome-text">@foreach (preg_split('/\R\s*\R/u', setting('welcome_text', config('homepage.welcome_text'))) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
                <div class="fleet-welcome-signature"><span>Hormat kami,</span><strong>{{ $commanderName ?: $commanderPosition }}</strong>@if ($commanderName)<span>{{ $commanderPosition }}</span>@endif</div>
            </div>
        </div>
    </section>

    <section class="fleet-section fleet-news" aria-labelledby="news-title"><div class="container">
        <div class="fleet-section-heading"><div><span class="fleet-eyebrow">KABAR DARI KESATUAN</span><h2 id="news-title">Berita terbaru</h2><p>Informasi, kegiatan, dan cerita pengabdian dari satuan.</p></div><a href="{{ route('site.posts.index', 'berita') }}" class="fleet-button outline">Semua berita</a></div>
        @if ($berita->isNotEmpty())
            @php $featured = $berita->first(); @endphp
            <div class="fleet-news-layout">
                <article class="fleet-news-feature"><a class="fleet-news-cover" href="{{ $featured->url() }}"><img src="{{ media_url($featured->thumbnail) }}" alt="" loading="lazy"><span class="fleet-category">{{ $featured->category?->name ?? 'Berita satuan' }}</span></a><div class="fleet-feature-body"><div class="fleet-meta"><span>{{ tgl($featured->displayDate(), 'D MMMM YYYY') }}</span><span>{{ $featured->unit?->name ?? 'Puslatdiksarmil' }}</span></div><h3><a href="{{ $featured->url() }}">{{ $featured->judul }}</a></h3><p>{{ $featured->excerpt(165) }}</p><a href="{{ $featured->url() }}" class="fleet-text-link">Baca selengkapnya</a></div></article>
                <div class="fleet-news-list">@foreach ($berita->skip(1)->take(3) as $post)<article><a href="{{ $post->url() }}" class="fleet-news-list-image"><img src="{{ thumb_url($post->thumbnail) }}" alt="" loading="lazy"></a><div><div class="fleet-meta">{{ tgl($post->displayDate(), 'D MMM YYYY') }}</div><h3><a href="{{ $post->url() }}">{{ $post->judul }}</a></h3><span class="fleet-news-unit">{{ $post->category?->name ?? 'Berita kesatuan' }}</span></div></article>@endforeach<div class="fleet-news-list-footer"><i class="bi bi-newspaper" aria-hidden="true"></i><span>Tetap terhubung dengan kabar satuan.</span><a href="{{ route('site.posts.index', 'berita') }}">Jelajahi berita</a></div></div>
            </div>
        @else <x-site.empty message="Berita kesatuan akan tampil setelah dipublikasikan." icon="bi-newspaper" /> @endif
    </div></section>

    <section class="fleet-section fleet-report-section" id="kegiatan-satuan" aria-labelledby="reports-title"><div class="container">
        <div class="fleet-section-heading"><div><span class="fleet-eyebrow">AKTIVITAS & PENGABDIAN</span><h2 id="reports-title">Setiap kegiatan punya cerita.</h2><p>Laporan kegiatan satuan yang terbuka untuk masyarakat.</p></div><a href="{{ route('site.reports.index') }}" class="fleet-button outline">Seluruh kegiatan</a></div>
        @if ($reports->isNotEmpty())
            @include('site.reports._cards', ['reports' => $reports])
        @else
            <div class="fleet-report-welcome"><div class="fleet-report-symbol" aria-hidden="true"><i class="bi bi-journal-richtext"></i></div><div><span class="fleet-eyebrow">PELAPORAN KEGIATAN SATUAN</span><h3>Dokumentasikan kegiatan.<br>Bagikan cerita pengabdian.</h3><p>Laporan foto dan video akan tampil setelah dipublikasikan. Admin satuan dapat mulai mencatat kegiatan melalui Portal Satuan.</p></div><a href="{{ route('admin.reports.create') }}" class="fleet-button primary">Buat laporan kegiatan</a></div>
        @endif
        <div class="fleet-topic-links"><span>Jelajahi kegiatan:</span><a href="{{ route('site.reports.index', ['kategori' => 'latihan']) }}">Latihan</a><a href="{{ route('site.reports.index', ['kategori' => 'pembinaan_mental']) }}">Pembinaan prajurit</a><a href="{{ route('site.reports.index', ['kategori' => 'kemanusiaan']) }}">Pengabdian masyarakat</a><a href="{{ route('site.reports.index', ['kategori' => 'kerja_sama']) }}">Kerja sama</a></div>
    </div></section>

    <section class="fleet-section fleet-about" aria-labelledby="about-title"><div class="container"><div class="fleet-about-layout">
        <div class="fleet-about-visual">
            <div class="fleet-about-seal"><img src="{{ $aboutImage }}" width="260" height="260" alt="Gambar {{ setting('about_name', config('homepage.about_name')) }}" loading="lazy"></div>
            <div class="fleet-about-name">
                <strong>{{ setting('about_name', config('homepage.about_name')) }}</strong>
                <span class="fleet-about-full-name">{{ setting('about_full_name', config('homepage.about_full_name')) }}</span>
                <span class="fleet-about-motto">{{ setting('about_motto', config('homepage.about_motto')) }}</span>
            </div>
            <div class="fleet-about-mark" aria-hidden="true">AL</div>
        </div>
        <div class="fleet-about-copy">
            <span class="fleet-eyebrow">{{ setting('about_eyebrow', config('homepage.about_eyebrow')) }}</span>
            <h2 id="about-title">{{ setting('about_title', config('homepage.about_title')) }}<br><span>{{ setting('about_subtitle', config('homepage.about_subtitle')) }}</span></h2>
            @foreach (preg_split('/\R\s*\R/u', setting('about_description', config('homepage.about_description'))) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            <div class="fleet-values">
                <div><i class="bi bi-shield-check" aria-hidden="true"></i><span>{{ setting('about_value_1', config('homepage.about_value_1')) }}</span></div>
                <div><i class="bi bi-compass" aria-hidden="true"></i><span>{{ setting('about_value_2', config('homepage.about_value_2')) }}</span></div>
                <div><i class="bi bi-people" aria-hidden="true"></i><span>{{ setting('about_value_3', config('homepage.about_value_3')) }}</span></div>
            </div>
            <a href="{{ setting('about_button_url', route('site.about')) }}" class="fleet-button navy">{{ setting('about_button_label', config('homepage.about_button_label')) }}</a>
        </div>
    </div></div></section>

    <section class="fleet-section fleet-gallery" aria-labelledby="gallery-title"><div class="container">
        <div class="fleet-section-heading"><div><span class="fleet-eyebrow">CERITA DALAM LENSA</span><h2 id="gallery-title">Momen yang berarti.</h2><p>Lebih dekat dengan keseharian dan pengabdian prajurit.</p></div><div class="fleet-actions"><a href="{{ route('site.gallery.photos') }}" class="fleet-button glass">Galeri foto</a><a href="{{ route('site.gallery.videos') }}" class="fleet-button glass">Galeri video</a></div></div>
        @if ($albums->isNotEmpty())<div class="fleet-gallery-layout">@foreach ($albums->take(3) as $album)<a href="{{ route('site.gallery.album', $album->slug) }}" class="fleet-gallery-item"><img src="{{ media_url($album->cover?->path) }}" alt="Dokumentasi {{ $album->judul }}" loading="lazy"><span class="fleet-image-label"><i class="bi bi-images" aria-hidden="true"></i> {{ $album->photos_count }} foto</span><div><span>{{ tgl($album->tanggal ?? $album->published_at) }}</span><h3>{{ $album->judul }}</h3></div></a>@endforeach</div>@else<div class="fleet-gallery-empty"><i class="bi bi-camera" aria-hidden="true"></i><p>Galeri dokumentasi akan hadir setelah kegiatan dipublikasikan.</p></div>@endif
        @if ($videos->isNotEmpty())<div class="fleet-videos">@foreach ($videos as $video)<article><button type="button" class="video-thumb" data-embed="{{ $video->embedUrl() }}" data-title="{{ $video->judul }}" aria-label="Putar video: {{ $video->judul }}"><img src="{{ $video->thumbnailUrl() }}" alt="" loading="lazy"><span class="play"><i class="bi bi-play-fill" aria-hidden="true"></i></span></button><div><span class="fleet-eyebrow">VIDEO KEGIATAN</span><h3>{{ $video->judul }}</h3></div></article>@endforeach</div>@endif
    </div></section>

    <section class="fleet-section" aria-labelledby="agenda-title"><div class="container"><div class="fleet-information-layout">
        <div class="fleet-agenda"><div class="fleet-section-heading"><div><span class="fleet-eyebrow">CATAT TANGGALNYA</span><h2 id="agenda-title">Agenda satuan</h2></div><a href="{{ route('site.agenda') }}" class="fleet-text-link">Seluruh agenda</a></div>@forelse ($agendas as $agenda)<article class="fleet-agenda-item"><time class="fleet-date"><strong>{{ $agenda->mulai->format('d') }}</strong><span>{{ tgl($agenda->mulai, 'MMM') }}</span></time><div><h3>{{ $agenda->judul }}</h3><p><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $agenda->lokasi }}</p></div></article>@empty<div class="fleet-agenda-empty"><i class="bi bi-calendar3" aria-hidden="true"></i><p>Agenda mendatang akan tampil setelah dipublikasikan.</p></div>@endforelse</div>
        <div class="fleet-education"><span class="fleet-eyebrow">PENGETAHUAN & KARAKTER</span><h2>Edukasi & pembinaan</h2><p>Materi untuk memperluas wawasan dan memperkuat nilai pengabdian.</p>@forelse ($edukasi->take(2) as $post)<a href="{{ $post->url() }}" class="fleet-education-item"><i class="bi bi-journal-text" aria-hidden="true"></i><span>{{ $post->judul }}</span></a>@empty<p class="fleet-muted">Materi edukasi akan tampil setelah dipublikasikan.</p>@endforelse<a href="{{ route('site.posts.index', 'edukasi') }}" class="fleet-text-link">Seluruh materi edukasi</a></div>
    </div></div></section>

    @if ($sliders->isNotEmpty())<section class="fleet-highlights"><div class="container">@foreach ($sliders as $slide)<article><span class="fleet-eyebrow">SOROTAN SATUAN</span><h2>{{ $slide->judul }}</h2>@if ($slide->subjudul)<p>{{ $slide->subjudul }}</p>@endif @if ($slide->link)<a href="{{ $slide->link }}" class="fleet-text-link">Selengkapnya</a>@endif</article>@endforeach</div></section>@endif

    <section class="fleet-connect"><div class="container"><div class="fleet-connect-panel"><div class="fleet-connect-icon" aria-hidden="true"><i class="bi bi-chat-square-text"></i></div><div><span class="fleet-eyebrow">TERBUKA & TERHUBUNG</span><h2>Informasi yang Anda butuhkan,<br>lebih mudah dijangkau.</h2><p>Akses informasi publik atau hubungi satuan melalui kanal yang tersedia.</p></div><div class="fleet-actions"><a href="{{ route('site.ppid') }}" class="fleet-button primary">Informasi publik</a><a href="{{ route('site.contact') }}" class="fleet-button glass">Hubungi kami</a></div></div></div></section>
@endsection
