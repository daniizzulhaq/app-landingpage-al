@extends('layouts.public')
@section('title', 'Galeri '.$label)
@section('description', 'Galeri '.$label.' '.setting('site_name').'.')
@section('content')
    <x-site.page-hero :title="'Galeri '.$label" :crumbs="['Galeri' => null, $label => null]" />
    <section class="section"><div class="container">
        @if ($albums->isEmpty())<x-site.empty :message="'Belum ada publikasi '.$label.'.'" icon="bi-images" />
        @else
            <div class="row g-4">@foreach ($albums as $album)
                <div class="col-sm-6 col-lg-4"><a href="{{ route('site.gallery.album', $album->slug) }}" class="card-clean">
                    <div class="card-media" style="aspect-ratio:4/5"><img src="{{ thumb_url($album->cover?->path) }}" alt="{{ $album->judul }}" loading="lazy"><span class="album-count">{{ $album->photos_count }} gambar</span></div>
                    <div class="card-body-clean"><h2 class="card-title-clean h6">{{ $album->judul }}</h2><div class="card-meta mb-0">{{ tgl($album->tanggal ?? $album->published_at) }}</div></div>
                </a></div>
            @endforeach</div>
            <div class="mt-5">{{ $albums->links() }}</div>
        @endif
    </div></section>
@endsection
