@php $detail = $detail ?? false; $heading = $detail ? 'h1' : 'h2'; @endphp
<article class="featured-release">
    <header class="featured-release-heading">
        <span class="eyebrow" style="text-transform:none">Produk Unggulan</span>
        <{{ $heading }} class="featured-release-title">@if ($detail){{ $product->judul }}@else<a href="{{ $product->url() }}">{{ $product->judul }}</a>@endif</{{ $heading }}>
        @if ($product->published_at)<div class="featured-release-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ tgl($product->published_at) }}</div>@endif
    </header>
    <figure class="featured-release-figure">
        @if ($product->foto)
            <a href="{{ media_url($product->foto) }}" data-lightbox="produk-{{ $product->id }}" data-caption="{{ $product->caption ?: $product->judul }}" class="featured-release-photo" aria-label="Perbesar sampul {{ $product->judul }}"><img src="{{ media_url($product->foto) }}" alt="{{ $product->caption ?: $product->judul }}" loading="lazy"></a>
        @else
            <div class="featured-release-photo"><img src="{{ media_url(null) }}" alt="Dokumentasi kegiatan belum tersedia" loading="lazy"></div>
        @endif
        @if ($product->caption)<figcaption>{{ $product->caption }}</figcaption>@endif
    </figure>
    @if ($product->activityPhotos())
        <section class="featured-release-activities" aria-labelledby="activity-heading-{{ $product->id }}">
            <{{ $detail ? 'h2' : 'h3' }} class="h4" id="activity-heading-{{ $product->id }}">Kegiatan yang Dilaksanakan</{{ $detail ? 'h2' : 'h3' }}>
            <p class="featured-release-gallery-help">{{ count($product->activityPhotos()) }} foto kegiatan · Klik foto untuk memperbesar dan melihat galeri.</p>
            <div class="featured-release-gallery">
                @foreach ($product->activityPhotos() as $activity)
                    <figure class="featured-activity-figure">
                        @if ($activity['judul'])<{{ $detail ? 'h3' : 'h4' }} class="featured-activity-heading">{{ $activity['judul'] }}</{{ $detail ? 'h3' : 'h4' }}>@endif
                        <a href="{{ media_url($activity['path']) }}" data-lightbox="produk-{{ $product->id }}" data-caption="{{ $activity['judul'] ?: Str::limit($activity['caption'] ?: $product->judul, 200) }}" class="featured-release-photo" aria-label="Perbesar foto kegiatan {{ $loop->iteration }}: {{ $activity['judul'] ?: $product->judul }}"><img src="{{ media_url($activity['path']) }}" alt="{{ $activity['judul'] ?: $product->judul.' - Foto kegiatan '.$loop->iteration }}" loading="lazy"></a>
                        @if ($activity['caption'])<figcaption>{{ $activity['caption'] }}</figcaption>@endif
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
    @if ($product->isi)<div class="featured-release-body prose">{!! $product->isi !!}</div>@endif
    @unless ($detail)<footer class="featured-release-footer"><a href="{{ $product->url() }}">Buka halaman rilis <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></footer>@endunless
</article>
