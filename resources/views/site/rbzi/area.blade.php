@extends('layouts.public')
@section('title', $area['title'].' — RB/ZI')
@section('description', $area['summary'])
@section('content')
    <x-site.page-hero :title="$area['title']" :subtitle="$area['summary']" :crumbs="['RB/ZI' => route('site.rbzi.index'), $area['title'] => null]" />
    <section class="section">
        <div class="container">
            <div class="detail-panel mb-5">
                @if ($page?->gambar)<a href="{{ media_url($page->gambar) }}" data-lightbox="bidang" data-caption="{{ $area['title'] }}" class="d-block article-cover mb-4"><img src="{{ media_url($page->gambar) }}" alt="{{ $area['title'] }}" loading="lazy"></a>@endif
                <div class="prose">{!! $page?->isi ?: '<p>'.e($area['summary']).'</p>' !!}</div>
            </div>
            <x-site.section-head title="Kegiatan & publikasi bidang" />
            @if ($posts->isEmpty())<x-site.empty message="Belum ada publikasi pada bidang ini." icon="bi-newspaper" />
            @else<div class="row g-4">@foreach ($posts as $post)<div class="col-md-6 col-lg-4"><x-site.post-card :post="$post" /></div>@endforeach</div><div class="mt-5">{{ $posts->links() }}</div>@endif
            <a href="{{ route('site.rbzi.index') }}" class="btn btn-outline-navy mt-4"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Semua Bidang RB/ZI</a>
        </div>
    </section>
@endsection
