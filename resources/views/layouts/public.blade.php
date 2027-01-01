@php
    $siteName = setting('site_name', 'PUSLATDIKSARMIL KODIKLATAL');
    $tagline = setting('site_tagline', 'Pusat Latihan Pendidikan Dasar Militer');
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $fullTitle = $pageTitle ? $pageTitle.' | '.$siteName : $siteName.' — '.$tagline;
    $metaDesc = Str::limit(trim($__env->yieldContent('description')) ?: setting('meta_description', $tagline), 160);
    $ogImage = trim($__env->yieldContent('og_image')) ?: (setting('og_image') ? media_url(setting('og_image')) : site_logo_url());
    $logo = site_logo_url();
    $satuanMenu = App\Support\SatuanNavigation::menu();
    $satuanPattern = 'site.related-units.*|site.units.*|site.schools';
    $nav = [
        ['Beranda', route('home'), 'home', []],
        ['Profil', null, 'site.about|site.profile*|site.leaders|site.structure', [
            ['Visi & Misi', route('site.profile.section', 'visi-misi')],
            ['Tugas & Fungsi', route('site.profile.section', 'tugas-fungsi')],
            ['Sejarah Singkat', route('site.profile.section', 'sejarah-singkat')],
            ['Struktur Organisasi', route('site.structure')],
            ['Tentang Puslatdiksarmil Kodiklatal', route('site.about')],
            ['Profil Puslatdiksarmil', route('site.profile')],
            ['Profil Pimpinan', route('site.leaders')],
            ['Komandan dari Masa ke Masa', route('site.commanders')],
        ]],
        ['Galeri', null, 'site.gallery.*', [
            ['Video', route('site.gallery.videos')],
            ['Penpas', route('site.gallery.collection', 'penpas')],
            ['Ucapan', route('site.gallery.collection', 'ucapan')],
            ['Majalah', route('site.gallery.magazines')],
            ['Foto', route('site.gallery.photos')],
        ]],
        [$satuanMenu['label'], null, $satuanPattern,
            collect($satuanMenu['groups'])->map(fn ($group) => [$group['label'], null,
                collect($group['children'])->map(fn ($child) => [$child[0], route('site.units.show', $child[2])])->all(),
            ])->all()
        ],
        ['Publikasi', null, 'site.posts.*|site.agenda', [
            ['Berita dan Siaran Pers', route('site.posts.index', 'berita')],
            ['Kegiatan', route('site.posts.index', 'kegiatan')],
            ['Agenda', route('site.agenda')],
            ['Pengumuman', route('site.posts.index', 'pengumuman')],
            ['Edukasi dan Pembinaan', route('site.posts.index', 'edukasi')],
        ]],
        ['Pelaporan Kegiatan', route('site.reports.index'), 'site.reports.*', []],
        ['Produk Unggulan', route('site.products.index'), 'site.products.*', []],
        ['RB/ZI', null, 'site.rbzi.*', [
            ['Bidang', route('site.rbzi.index')],
            ['Survei Kepuasan', route('site.rbzi.survey')],
        ]],
        ['Informasi Publik', null, 'site.ppid*|site.contact|site.services.*|site.complaints|site.faq', [
            ['PPID', route('site.ppid')],
            ['Informasi Layanan', route('site.services.index')],
            ['Pengaduan dan Bantuan', route('site.complaints')],
            ['FAQ', route('site.faq')],
            ['Kontak dan Lokasi', route('site.contact')],
        ]],
    ];
    $nav = array_filter($nav, fn ($item) => $item[2] !== $satuanPattern || count($item[3]) > 0);
    $isActive = fn ($patterns) => collect(explode('|', $patterns))->contains(fn ($p) => request()->routeIs($p));
    $socials = collect(config('site.social_icons'))->filter(fn ($icon, $key) => setting($key));
    $isHome = request()->routeIs('home');
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#0b1f3a">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle ?: $siteName }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle ?: $siteName }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    @stack('meta')
    <link rel="icon" href="{{ $logo }}">
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans/latin-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v=5" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}?v=12" rel="stylesheet">
    @unless ($isHome)
        <link href="{{ asset('css/pages.css') }}?v=3" rel="stylesheet">
    @endunless
    <link href="{{ asset('css/naval.css') }}?v=14" rel="stylesheet">
    @stack('styles')
</head>
<body @class(['public-site', 'home-page' => $isHome, 'public-inner' => ! $isHome])>
<a href="#konten" class="visually-hidden-focusable skip-link">Langsung ke konten</a>

<div class="topbar d-none d-lg-block">
    <div class="container d-flex align-items-center gap-4">
        <span class="portal-label">PUSAT PELATIHAN DAN PENDIDIKAN DASAR MILITER KODIKLATAL</span>
        @if (setting('telepon'))
            <a href="{{ tel_link(setting('telepon')) }}"><i class="bi bi-telephone me-1"></i>{{ setting('telepon') }}</a>
        @endif
        @if (setting('email'))
            <a href="mailto:{{ setting('email') }}"><i class="bi bi-envelope me-1"></i>{{ setting('email') }}</a>
        @endif
        <div class="ms-auto d-flex gap-3">
            <span class="fleet-top-motto">KRIDA WIRA SATYA</span>
            @foreach ($socials as $key => $icon)
                <a href="{{ setting($key) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($key) }}"><i class="bi {{ $icon }}"></i></a>
            @endforeach
        </div>
    </div>
</div>

<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ $logo }}" alt="Logo {{ $siteName }}" width="88" height="96">
                <span class="brand-text">
                    <span class="brand-name">PUSLATDIKSARMIL KODIKLATAL</span>
                    <span class="brand-tagline d-none d-sm-block">PENUH SEMANGAT, BERANI DAN SETIA</span>
                </span>
            </a>
            <div class="d-flex align-items-center gap-2 order-xl-last ms-auto ms-xl-3">
                <button class="btn btn-icon" type="button" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn naval-portal" aria-label="Masuk portal satuan">
                    <i class="bi bi-person-badge" aria-hidden="true"></i><span>Portal Satuan</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    @foreach ($nav as [$label, $url, $pattern, $children])
                        @php $isSatuanMenu = $pattern === $satuanPattern; @endphp
                        @if (empty($children))
                            <li class="nav-item"><a class="nav-link {{ $isActive($pattern) ? 'active' : '' }}" href="{{ $url }}" @if ($isActive($pattern)) aria-current="page" @endif>{{ $label }}</a></li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $isActive($pattern) ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" @if ($isSatuanMenu) data-bs-auto-close="outside" @endif aria-expanded="false">{{ $label }}<i class="bi bi-chevron-down nav-caret" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu {{ $isSatuanMenu ? 'satuan-menu' : '' }}">
                                    @foreach ($children as $child)
                                        @php [$cLabel, $cUrl] = $child; $subChildren = $child[2] ?? []; @endphp
                                        @if ($subChildren)
                                            <li>
                                                <details class="satuan-submenu">
                                                    <summary class="dropdown-item">{{ $cLabel }}<i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                                                    <ul class="satuan-submenu-links">
                                                        @foreach ($subChildren as [$subLabel, $subUrl])
                                                            <li><a class="dropdown-item" href="{{ $subUrl }}">{{ $subLabel }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                </details>
                                            </li>
                                        @else
                                            <li><a class="dropdown-item {{ url()->current() === $cUrl ? 'active' : '' }}" href="{{ $cUrl }}">{{ $cLabel }}</a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
</header>

<main id="konten">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="naval-footer-motto"><div class="container"><span>PUSLATDIKSARMIL</span><strong>Krida Wira Satya.</strong><span>PENUH SEMANGAT, BERANI DAN SETIA</span></div></div>
    <div class="container footer-main">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ $logo }}" alt="" width="64" height="64" loading="lazy" style="object-fit:contain">
                    <div>
                        <div class="footer-brand">{{ $siteName }}</div>
                        <div class="small" style="color:var(--brass-light)">{{ $tagline }}</div>
                    </div>
                </div>
                <p class="small mb-3">Kawah Candradimuka pertama Prajurit TNI Angkatan Laut</p>
                <p class="small mb-3">Informasi kegiatan Puslatdiksarmil Kodiklatal untuk dipublikasikan kepada Masyarakat</p>
                @if (setting('alamat'))<p class="small mb-2"><i class="bi bi-geo-alt me-2"></i>{{ setting('alamat') }}</p>@endif
                @if (setting('jam_pelayanan'))<p class="small mb-0" style="white-space:pre-line"><i class="bi bi-clock me-2"></i>{{ setting('jam_pelayanan') }}</p>@endif
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="footer-title">Kesatuan</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('site.about') }}">Tentang Puslatdiksarmil Kodiklatal</a></li>
                    <li><a href="{{ route('site.reports.index') }}">Pelaporan Kegiatan Satuan</a></li>
                    <li><a href="{{ route('site.products.index') }}">Produk Unggulan</a></li>
                    <li><a href="{{ route('site.structure') }}">Struktur Organisasi</a></li>
                    <li><a href="{{ route('site.units.index') }}">Satuan Kerja</a></li>
                    <li><a href="{{ route('site.rbzi.index') }}">Reformasi Birokrasi / Zona Integritas</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h2 class="footer-title">Informasi Publik</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('site.services.index') }}">Informasi Layanan</a></li>
                    <li><a href="{{ route('site.complaints') }}">Pengaduan dan Bantuan</a></li>
                    <li><a href="{{ route('site.faq') }}">FAQ</a></li>
                    <li><a href="{{ route('site.ppid') }}">PPID</a></li>
                    <li><a href="{{ route('site.contact') }}">Kontak dan Lokasi</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h2 class="footer-title">Dokumentasi Satuan</h2>
                <p class="small">Ikuti kegiatan latihan, pembinaan, dan pengabdian melalui dokumentasi yang telah dipublikasikan.</p>
                <div class="d-flex flex-wrap gap-3"><a href="{{ route('site.gallery.photos') }}">Galeri foto</a><a href="{{ route('site.gallery.videos') }}">Galeri video</a></div>
                <ul class="footer-links mt-3">
                    @if (setting('telepon'))<li><a href="{{ tel_link(setting('telepon')) }}"><i class="bi bi-telephone me-2"></i>{{ setting('telepon') }}</a></li>@endif
                    @if (setting('email'))<li><a href="mailto:{{ setting('email') }}"><i class="bi bi-envelope me-2"></i>{{ setting('email') }}</a></li>@endif
                </ul>
                @if ($socials->isNotEmpty())
                    <div class="footer-social mt-3">
                        @foreach ($socials as $key => $icon)
                            <a href="{{ setting($key) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($key) }}"><i class="bi {{ $icon }}"></i></a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} {{ $siteName }}. Hak cipta dilindungi.</span>
            <a href="{{ route('admin.login') }}" rel="nofollow">Admin</a>
        </div>
    </div>
</footer>

{{-- Modal pencarian --}}
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                    <h2 class="h6 mb-0" id="searchModalLabel">Cari berita, layanan, atau dokumen</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pencarian"></button>
                </div>
                <form action="{{ route('site.search') }}" method="GET" role="search">
                    <div class="input-group input-group-lg">
                        <input type="search" name="q" class="form-control" placeholder="Cari berita, kegiatan, atau informasi" aria-label="Kata kunci" minlength="2" required>
                        <button class="btn btn-navy" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Cari</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Lightbox gambar --}}
<div class="modal fade lightbox" id="lightbox" tabindex="-1" aria-label="Pratinjau gambar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <div class="lightbox-toolbar">
                <span class="lightbox-counter small"></span>
                <a href="#" class="btn btn-sm btn-light lightbox-download" download><i class="bi bi-download"></i> Unduh</a>
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="lightbox-stage">
                <button type="button" class="lightbox-nav prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <img src="" alt="" class="lightbox-img">
                <button type="button" class="lightbox-nav next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
            </div>
            <p class="lightbox-caption"></p>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/site.js') }}?v=5"></script>
@stack('scripts')
</body>
</html>
