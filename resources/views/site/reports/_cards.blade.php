<div class="row g-4">
    @foreach ($reports as $report)
        <div class="col-sm-6 col-lg-4"><a href="{{ route('site.reports.show', $report->slug) }}" class="card-clean h-100">
            <div class="card-media" style="aspect-ratio:4/3">
                @if ($report->photos)<img src="{{ thumb_url($report->photos[0]) }}" alt="Dokumentasi {{ $report->judul }}" loading="lazy">
                @elseif ($report->youtube_url)<img src="https://i.ytimg.com/vi/{{ youtube_id($report->youtube_url) }}/hqdefault.jpg" alt="Video {{ $report->judul }}" loading="lazy">
                @else<div class="d-flex justify-content-center align-items-center h-100 bg-dark text-white"><i class="bi bi-camera-video fs-1" aria-hidden="true"></i></div>@endif
            </div>
            <div class="card-body-clean">
                <span class="badge bg-primary-subtle text-primary mb-2">{{ $report->categoryLabel() }}</span>
                <h2 class="card-title-clean h5">{{ $report->judul }}</h2>
                <p class="card-text-clean">{{ Str::limit($report->deskripsi, 130) }}</p>
                <div class="card-meta"><span>{{ $report->unit?->name ?? 'Satuan' }}</span><span>{{ tgl($report->tanggal) }}</span></div>
                <div class="d-flex gap-3 small text-muted">@if ($report->photos)<span><i class="bi bi-images me-1" aria-hidden="true"></i>{{ count($report->photos) }} foto</span>@endif @if ($report->video_path || $report->youtube_url)<span><i class="bi bi-play-circle me-1" aria-hidden="true"></i>Video</span>@endif</div>
            </div>
        </a></div>
    @endforeach
</div>
