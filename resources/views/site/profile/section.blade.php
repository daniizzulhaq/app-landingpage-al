@extends('layouts.public')
@section('title', $title)
@section('description', $title.' Puslatdiksarmil Kodiklatal.')
@section('content')
    <x-site.page-hero :title="$title" :crumbs="['Profil' => route('site.profile'), $title => null]" subtitle="Mengenal lebih dekat Puslatdiksarmil Kodiklatal." />
    <section class="section"><div class="container"><div class="detail-panel">
        @if ($page->gambar)<a href="{{ media_url($page->gambar) }}" data-lightbox="profil" data-caption="{{ $page->judul }}" class="d-block article-cover mb-4"><img src="{{ media_url($page->gambar) }}" alt="{{ $page->judul }}" loading="lazy"></a>@endif
        @if ($page->isi)<div class="prose">{!! $page->isi !!}</div>@else<x-site.empty message="Konten profil belum tersedia." />@endif
    </div></div></section>
@endsection
