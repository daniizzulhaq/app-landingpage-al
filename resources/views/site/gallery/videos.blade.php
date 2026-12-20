@extends('layouts.public')
@section('title', 'Galeri Video')
@section('description', 'Video kegiatan dan informasi dari '.setting('site_name', 'PUSLATDIKSARMIL KODIKLATAL').'.')

@section('content')
    <x-site.page-hero title="Galeri Video" :crumbs="['Galeri' => null, 'Video' => null]" />
    <section class="section">
        <div class="container">
            @if ($reports->isNotEmpty())
                <h2 class="h4 mb-4">Video kegiatan satuan</h2>
                <div class="row g-4">
                    @foreach ($reports as $report)
                        <div class="col-md-6 col-lg-4"><div class="card-clean h-100">
                            @if ($report->video_path)
                                <video controls playsinline preload="metadata" class="w-100" style="aspect-ratio:16/9;background:#101e31" @if ($report->photos) poster="{{ media_url($report->photos[0]) }}" @endif><source src="{{ media_url($report->video_path) }}"></video>
                            @else
                                <div class="ratio ratio-16x9"><iframe src="{{ $report->embedUrl() }}" title="Video {{ $report->judul }}" loading="lazy" allowfullscreen></iframe></div>
                            @endif
                            <div class="card-body-clean"><h3 class="card-title-clean h5"><a href="{{ route('site.reports.show', $report->slug) }}">{{ $report->judul }}</a></h3><p class="card-text-clean">{{ Str::limit($report->deskripsi, 130) }}</p><div class="card-meta"><span>{{ $report->unit?->name }}</span><span>{{ tgl($report->tanggal) }}</span></div><a href="{{ route('site.reports.show', $report->slug) }}">Lihat laporan kegiatan</a></div>
                        </div></div>
                    @endforeach
                </div>
                <div class="mt-4 mb-5">{{ $reports->links() }}</div>
            @endif
            @if ($videos->isEmpty())
                @if ($reports->isEmpty())<x-site.empty message="Belum ada video." icon="bi-camera-video" />@endif
            @else
                <div class="row g-4">
                    @foreach ($videos as $v)
                        <div class="col-md-6 col-lg-4">
                            <div class="card-clean">
                                <button type="button" class="video-thumb" data-embed="{{ $v->embedUrl() }}" data-title="{{ $v->judul }}" aria-label="Putar video: {{ $v->judul }}">
                                    <img src="{{ $v->thumbnailUrl() }}" alt="" loading="lazy"><span class="play"><i class="bi bi-play-fill"></i></span>
                                </button>
                                <div class="card-body-clean">
                                    <h2 class="card-title-clean h6">{{ $v->judul }}</h2>
                                    @if ($v->deskripsi)<p class="card-text-clean">{{ $v->deskripsi }}</p>@endif
                                    @if ($v->tanggal)<div class="card-meta mt-2 mb-0"><span><i class="bi bi-calendar3"></i>{{ tgl($v->tanggal) }}</span></div>@endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 d-flex justify-content-center">{{ $videos->links() }}</div>
            @endif
        </div>
    </section>
@endsection
