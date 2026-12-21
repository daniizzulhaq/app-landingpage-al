@extends('layouts.public')
@section('title', $unit['name'])
@section('description', $unit['description'].' — satuan di lingkungan Kodiklatal.')
@section('content')
    <x-site.page-hero :title="$unit['name']" :subtitle="$unit['description']" :crumbs="['Satuan' => route('site.units.index'), $unit['name'] => null]" />
    <section class="section"><div class="container"><div class="detail-panel">
        @if ($page?->gambar)<img src="{{ media_url($page->gambar) }}" class="img-fluid rounded-4 mb-4" alt="{{ $unit['name'] }}" loading="lazy">@endif
        @if ($page?->isi)<div class="prose mb-4">{!! $page->isi !!}</div>@endif
        @if ($slug === 'puslatdiksarmil')
            <div class="d-flex flex-wrap gap-2 mb-4"><a href="{{ route('site.profile.section', 'visi-misi') }}" class="btn btn-outline-navy">Visi & Misi</a><a href="{{ route('site.profile.section', 'tugas-fungsi') }}" class="btn btn-outline-navy">Tugas & Fungsi</a><a href="{{ route('site.profile.section', 'sejarah-singkat') }}" class="btn btn-outline-navy">Sejarah Singkat</a><a href="{{ route('site.structure') }}" class="btn btn-outline-navy">Struktur Organisasi</a></div>
        @endif
        <a href="{{ $unit['url'] }}" target="_blank" rel="noopener" class="btn btn-navy">Profil Resmi Kodiklatal <i class="bi bi-box-arrow-up-right ms-2" aria-hidden="true"></i></a>
    </div></div></section>
@endsection
