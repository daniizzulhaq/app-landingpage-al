@props(['title', 'subtitle' => null, 'crumbs' => [], 'headingTag' => 'h1', 'unitGroup' => null])
{{-- $crumbs: ['Label' => url|null, ...] — item terakhir otomatis aktif --}}
@php
    $trail = ['Beranda' => route('home')] + $crumbs;
    $ld = [];
    $pos = 1;
    foreach ($trail as $label => $url) {
        $ld[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $label, 'item' => $url ?: url()->current()];
    }
    $group = match (true) {
        request()->routeIs('site.about') => 'tentang',
        request()->routeIs('site.reports.*') => 'laporan',
        request()->routeIs('site.products.*') => 'produk',
        request()->routeIs('site.related-units.*', 'site.units.*', 'site.schools') => 'satuan',
        request()->routeIs('site.profile*', 'site.leaders', 'site.structure', 'site.commanders') => 'profil',
        request()->routeIs('site.rbzi.*') => 'rbzi',
        request()->routeIs('site.services.*', 'site.complaints', 'site.faq') => 'layanan',
        request()->routeIs('site.posts.*', 'site.agenda') => 'publikasi',
        request()->routeIs('site.gallery.*') => 'galeri',
        request()->routeIs('site.ppid*', 'site.contact') => 'informasi',
        default => 'pencarian',
    };
    $identity = [
        'tentang' => ['TNI ANGKATAN LAUT', 'bi-compass', 'Mengenal kegiatan satuan dan keterbukaan informasi publik.'],
        'laporan' => ['KETERBUKAAN INFORMASI PUBLIK', 'bi-clipboard-data', 'Laporan kegiatan satuan dalam dokumentasi foto dan video yang dapat diakses masyarakat.'],
        'produk' => ['KARYA & KEGIATAN UNGGULAN', 'bi-award', 'Dokumentasi dan rilis produk unggulan Puslatdiksarmil.'],
        'profil' => ['MENGENAL KESATUAN', 'bi-compass', 'Mengenal lebih dekat organisasi dan pengabdian Puslatdiksarmil.'],
        'satuan' => request()->routeIs('site.related-units.*')
            ? ['SATUAN KODIKLATAL', 'bi-building', 'Mengenal satuan di lingkungan Kodiklatal.']
            : ['SATUAN PUSLATDIKSARMIL', 'bi-building', 'Informasi satuan kerja, pejabat, dan kegiatan di lingkungan Puslatdiksarmil.'],
        'rbzi' => ['BERSIH, AKUNTABEL, MELAYANI', 'bi-shield-check', 'Reformasi Birokrasi dan Zona Integritas melalui enam bidang perubahan.'],
        'layanan' => ['LAYANAN & INFORMASI', 'bi-person-vcard', 'Akses informasi layanan dan kanal komunikasi yang tersedia.'],
        'publikasi' => ['INFORMASI & PUBLIKASI', 'bi-newspaper', 'Kabar, kegiatan, dan informasi terkini dari satuan.'],
        'galeri' => ['CERITA DALAM LENSA', 'bi-camera', 'Dokumentasi kebersamaan, pelayanan, dan pengabdian di tengah masyarakat.'],
        'informasi' => ['TERBUKA & TERHUBUNG', 'bi-building-check', 'Akses informasi publik dan terhubung dengan Puslatdiksarmil.'],
        'pencarian' => ['PUSAT INFORMASI', 'bi-search', 'Temukan berita, layanan, dan dokumen yang Anda butuhkan dalam satu tempat.'],
    ][$group];
    $isSekolah = request()->routeIs('site.schools') || array_key_exists('Sekolah Pendidikan', $crumbs);
    $satuanLinks = $unitGroup
        ? collect($unitGroup['children'])->map(fn ($child) => [$child[0], route('site.units.show', $child[2]), request()->route('unit')?->slug === $child[2]])->all()
        : (request()->routeIs('site.related-units.*')
            ? collect(config('satuan'))->map(fn ($unit, $slug) => [$unit['name'], route('site.related-units.show', $slug), request()->route('slug') === $slug])->values()->all()
            : [
                ['Satuan Kerja Puslatdiksarmil', route('site.units.index'), request()->routeIs('site.units.index')],
                ['Sekolah Pendidikan', route('site.schools'), $isSekolah],
            ]);
    $sectionLinks = [
        'tentang' => [
            ['Tentang Puslatdiksarmil Kodiklatal', route('site.about'), true],
            ['Pelaporan Kegiatan', route('site.reports.index'), false],
        ],
        'laporan' => [
            ['Laporan Kegiatan', route('site.reports.index'), true],
            ['Galeri Foto', route('site.gallery.photos'), false],
            ['Galeri Video', route('site.gallery.videos'), false],
        ],
        'produk' => [
            ['Produk Unggulan', route('site.products.index'), true],
            ['Berita', route('site.posts.index', 'berita'), false],
        ],
        'profil' => [
            ['Visi & Misi', route('site.profile.section', 'visi-misi'), request()->route('section') === 'visi-misi'],
            ['Tugas & Fungsi', route('site.profile.section', 'tugas-fungsi'), request()->route('section') === 'tugas-fungsi'],
            ['Sejarah Singkat', route('site.profile.section', 'sejarah-singkat'), request()->route('section') === 'sejarah-singkat'],
            ['Tentang Puslatdiksarmil', route('site.about'), request()->routeIs('site.about')],
            ['Struktur Organisasi', route('site.structure'), request()->routeIs('site.structure')],
            ['Satuan Kerja', route('site.units.index'), request()->routeIs('site.units.*') && ! $isSekolah],
            ['Komandan dari Masa ke Masa', route('site.commanders'), request()->routeIs('site.commanders')],
        ],
        'satuan' => $satuanLinks,
        'layanan' => [
            ['Informasi Layanan', route('site.services.index'), request()->routeIs('site.services.*')],
            ['Pengaduan & Bantuan', route('site.complaints'), request()->routeIs('site.complaints')],
            ['Pertanyaan Umum', route('site.faq'), request()->routeIs('site.faq')],
        ],
        'publikasi' => [
            ['Berita', route('site.posts.index', 'berita'), request()->route('type') === 'berita'],
            ['Kegiatan', route('site.posts.index', 'kegiatan'), request()->route('type') === 'kegiatan'],
            ['Agenda', route('site.agenda'), request()->routeIs('site.agenda')],
            ['Pengumuman', route('site.posts.index', 'pengumuman'), request()->route('type') === 'pengumuman'],
            ['Edukasi & Pembinaan', route('site.posts.index', 'edukasi'), request()->route('type') === 'edukasi'],
        ],
        'galeri' => [
            ['Galeri Foto', route('site.gallery.photos'), request()->routeIs('site.gallery.photos', 'site.gallery.album')],
            ['Galeri Video', route('site.gallery.videos'), request()->routeIs('site.gallery.videos')],
            ['Penpas', route('site.gallery.collection', 'penpas'), request()->route('jenis') === 'penpas'],
            ['Ucapan', route('site.gallery.collection', 'ucapan'), request()->route('jenis') === 'ucapan'],
            ['Majalah', route('site.gallery.magazines'), request()->routeIs('site.gallery.magazines')],
        ],
        'rbzi' => [
            ['Bidang RB/ZI', route('site.rbzi.index'), request()->routeIs('site.rbzi.index', 'site.rbzi.area')],
            ['Survei Kepuasan', route('site.rbzi.survey'), request()->routeIs('site.rbzi.survey')],
        ],
        'informasi' => [
            ['PPID & Informasi Publik', route('site.ppid'), request()->routeIs('site.ppid*')],
            ['Kontak & Lokasi', route('site.contact'), request()->routeIs('site.contact')],
        ],
        'pencarian' => [],
    ][$group];
@endphp
<section class="page-hero">
    <div class="page-hero-pattern" aria-hidden="true"></div>
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                @foreach ($crumbs as $label => $url)
                    @if ($loop->last)
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($label, 60) }}</li>
                    @elseif (! $url)
                        <li class="breadcrumb-item text-white-50">{{ $label }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                    @endif
                @endforeach
            </ol>
        </nav>
        <div class="page-hero-layout">
            <div class="page-hero-copy">
                <span class="eyebrow"><span></span>{{ $identity[0] }}</span>
                <{{ $headingTag }} class="page-hero-title">{{ $title }}</{{ $headingTag }}>
                <p class="page-hero-description">{{ $subtitle ?: $identity[2] }}</p>
                {{ $slot }}
            </div>
            <div class="page-hero-mark" aria-hidden="true">
                <img src="{{ site_logo_url() }}" alt="" width="116" height="116">
                <span class="page-mark-caption">TNI ANGKATAN LAUT</span>
            </div>
        </div>
    </div>
</section>
@if ($sectionLinks)
    <nav class="section-navigation" aria-label="Navigasi {{ $group }}">
        <div class="container"><div class="section-navigation-links">
            @foreach ($sectionLinks as [$label, $url, $active])
                <a href="{{ $url }}" @class(['active' => $active]) @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div></div>
    </nav>
@endif
@push('meta')
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $ld], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
