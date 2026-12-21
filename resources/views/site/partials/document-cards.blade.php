@if ($documents->isEmpty())
    <x-site.empty :message="$emptyMessage" icon="bi-file-earmark-text" />
@else
    <div class="row g-4">
        @foreach ($documents as $document)
            <div class="col-md-6 col-lg-4">
                <article class="rbzi-card">
                    <span class="quick-icon mb-4"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i></span>
                    <div class="card-meta mb-2">{{ $document->tahun }} · {{ $document->extension() }}</div>
                    <h3>{{ $document->judul }}</h3>
                    @if ($document->deskripsi)<p>{{ $document->deskripsi }}</p>@endif
                    <a href="{{ media_url($document->path) }}" class="rbzi-card-link" target="_blank" rel="noopener">Baca dokumen <span class="visually-hidden">{{ $document->judul }}</span><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                </article>
            </div>
        @endforeach
    </div>
@endif
