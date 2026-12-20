@extends('layouts.public')
@section('title', $report->judul)
@section('description', Str::limit($report->deskripsi, 155))
@section('content')
    <x-site.page-hero :title="$report->judul" :subtitle="$report->categoryLabel()" :crumbs="['Pelaporan Kegiatan' => route('site.reports.index'), $report->judul => null]" />
    <section class="section"><div class="container">
        <div class="row g-5"><article class="col-lg-8">
            <div class="d-flex gap-3 flex-wrap mb-4 text-muted"><span><i class="bi bi-building me-1" aria-hidden="true"></i>{{ $report->unit?->name ?? 'Satuan' }}</span><span>{{ tgl($report->tanggal) }}</span>@if ($report->lokasi)<span>{{ $report->lokasi }}</span>@endif</div>
            <h2 class="h4">Pelaksanaan kegiatan</h2><div class="prose mb-5" style="white-space:pre-line">{{ $report->deskripsi }}</div>
            @if ($report->photos)
                <h2 class="h4 mb-3">Galeri foto kegiatan</h2><div class="gallery-grid mb-5">@foreach ($report->photos as $path)<a href="{{ media_url($path) }}" data-lightbox="report" data-caption="{{ $report->judul }}"><img src="{{ media_url($path) }}" class="img-fluid rounded" alt="{{ $report->judul }} — foto {{ $loop->iteration }}" loading="lazy"></a>@endforeach</div>
            @endif
            @if ($report->video_path || $report->embedUrl())
                <h2 class="h4 mb-3">Video kegiatan</h2>
                @if ($report->video_path)<video controls playsinline preload="metadata" class="w-100 rounded mb-4" @if ($report->photos) poster="{{ media_url($report->photos[0]) }}" @endif><source src="{{ media_url($report->video_path) }}">Browser Anda tidak mendukung pemutar video. <a href="{{ media_url($report->video_path) }}">Unduh video</a></video>@endif
                @if ($report->embedUrl())<div class="ratio ratio-16x9 mb-4"><iframe src="{{ $report->embedUrl() }}" title="Video {{ $report->judul }}" loading="lazy" allowfullscreen></iframe></div>@endif
            @endif
        </article><aside class="col-lg-4"><div class="card-clean p-4"><h2 class="h5">Dokumentasi kegiatan satuan</h2><p>Laporan ini merupakan publikasi kegiatan {{ $report->unit?->name ?? 'satuan' }}.</p><a href="{{ route('site.reports.index') }}" class="btn btn-outline-primary w-100 mb-3">Semua laporan kegiatan</a><div class="d-flex flex-wrap gap-3"><a href="{{ route('site.gallery.photos') }}">Galeri foto</a><a href="{{ route('site.gallery.videos') }}">Galeri video</a></div></div></aside></div>
    </div></section>
@endsection
