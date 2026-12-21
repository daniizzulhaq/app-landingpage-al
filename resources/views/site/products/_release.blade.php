@php $detail = $detail ?? false; $heading = $detail ? 'h1' : 'h2'; @endphp
<article class="featured-release">
    <header class="featured-release-heading">
        <span class="eyebrow" style="text-transform:none">Produk Unggulan</span>
        <{{ $heading }} class="featured-release-title">@if ($detail){{ $product->judul }}@else<a href="{{ $product->url() }}">{{ $product->judul }}</a>@endif</{{ $heading }}>
        @if ($product->published_at)<div class="featured-release-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ tgl($product->published_at) }}</div>@endif
    </header>
    <figure class="featured-release-figure">
        <a href="{{ media_url($product->foto) }}" data-lightbox="produk-{{ $product->id }}" data-caption="{{ $product->caption ?: $product->judul }}" class="featured-release-photo" aria-label="Perbesar foto {{ $product->judul }}"><img src="{{ media_url($product->foto) }}" alt="{{ $product->caption ?: $product->judul }}" loading="lazy"></a>
        @if ($product->caption)<figcaption>{{ $product->caption }}</figcaption>@endif
    </figure>
    <div class="featured-release-body prose">{!! $product->isi !!}</div>
    @unless ($detail)<footer class="featured-release-footer"><a href="{{ $product->url() }}">Buka halaman rilis <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></footer>@endunless
</article>
