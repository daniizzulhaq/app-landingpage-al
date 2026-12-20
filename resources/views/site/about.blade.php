@extends('layouts.public')
@section('title', 'Tentang Puslatdiksarmil Kodiklatal')
@section('description', 'Mengenal Puslatdiksarmil TNI Angkatan Laut, ruang lingkup kegiatan satuan, dan keterbukaan informasi publik.')
@section('content')
    <x-site.page-hero title="Tentang Puslatdiksarmil Kodiklatal" :crumbs="['Tentang Puslatdiksarmil Kodiklatal' => null]" />
    <section class="section fleet-about-page"><div class="container">
        <div class="fleet-about-layout">
            <div class="fleet-about-visual"><div class="fleet-about-seal"><img src="{{ site_logo_url() }}" width="260" height="260" alt="Lambang Puslatdiksarmil"></div><div class="fleet-about-name"><span>PUSLATDIKSARMIL</span><strong>Krida Wira Satya</strong><span>TNI ANGKATAN LAUT</span></div><div class="fleet-about-mark" aria-hidden="true">AL</div></div>
            <article class="fleet-about-copy"><span class="fleet-eyebrow">PUSAT PELATIHAN DAN PENDIDIKAN DASAR MILITER</span><h2>Karakter prajurit.<br>Semangat pengabdian.</h2>
                @if ($page && trim(strip_tags($page->isi ?? '')))
                    @if ($page->gambar)<img src="{{ media_url($page->gambar) }}" class="img-fluid rounded mb-4" alt="Dokumentasi TNI Angkatan Laut">@endif
                    <div class="prose">{!! \App\Support\Html::clean($page->isi) !!}</div>
                @else
                    <p>Portal ini menyajikan informasi kegiatan Puslatdiksarmil TNI Angkatan Laut, mulai dari latihan dan pembinaan anggota hingga kegiatan bersama instansi dan masyarakat.</p>
                    <p>Melalui keterbukaan informasi publik, masyarakat dapat mengikuti kegiatan satuan yang telah dipublikasikan dalam bentuk galeri foto dan video.</p>
                @endif
                <div class="fleet-values mt-4"><div><i class="bi bi-shield-check" aria-hidden="true"></i><span>Disiplin & karakter</span></div><div><i class="bi bi-compass" aria-hidden="true"></i><span>Semangat bahari</span></div><div><i class="bi bi-people" aria-hidden="true"></i><span>Pengabdian untuk negeri</span></div></div>
            </article>
        </div>
        <div class="fleet-scope-section">
            <div class="fleet-section-heading"><div><span class="fleet-eyebrow">RUANG LINGKUP PUBLIKASI</span><h2>Kegiatan yang dapat Anda ikuti.</h2><p>Informasi kegiatan satuan sesuai kelompok pelaksanaannya.</p></div><a href="{{ route('site.reports.index') }}" class="fleet-button outline">Lihat kegiatan satuan</a></div>
            <div class="fleet-scope-grid">
                @php $icons = ['bi-crosshair', 'bi-shield-check', 'bi-people', 'bi-broadcast']; $descriptions = ['Latihan dan kegiatan teritorial untuk mendukung kesiapan satuan.', 'Pembinaan karakter, kebersamaan, dan kesejahteraan anggota.', 'Kerja sama, kegiatan sosial, serta pengabdian kepada masyarakat.', 'Informasi kegiatan aktual yang telah disiapkan untuk publikasi.']; @endphp
                @foreach (config('activities.groups') as $group => $categories)
                    <article class="fleet-scope-card"><span class="fleet-scope-icon"><i class="bi {{ $icons[$loop->index] ?? 'bi-journal' }}" aria-hidden="true"></i></span><h3>{{ $group }}</h3><p>{{ $descriptions[$loop->index] ?? '' }}</p><button type="button" class="fleet-scope-toggle" data-bs-toggle="collapse" data-bs-target="#scope-{{ $loop->index }}" aria-expanded="false" aria-controls="scope-{{ $loop->index }}">Lihat jenis kegiatan <i class="bi bi-chevron-down" aria-hidden="true"></i></button><div class="collapse" id="scope-{{ $loop->index }}"><ul>@foreach ($categories as $key => $category)<li><a href="{{ route('site.reports.index', ['kategori' => $key]) }}">{{ $category }}</a></li>@endforeach</ul></div></article>
                @endforeach
            </div>
        </div>
        <div class="fleet-about-callout"><span class="fleet-access-icon"><i class="bi bi-clipboard-data" aria-hidden="true"></i></span><div><h2>Dokumentasi kegiatan yang terbuka.</h2><p>Admin satuan menyampaikan laporan beserta foto atau video. Dokumentasi yang telah ditayangkan dapat diakses oleh masyarakat.</p></div><a href="{{ route('site.reports.index') }}" class="fleet-button navy">Pelaporan Kegiatan Satuan</a></div>
    </div></section>
@endsection