@extends('layouts.public')
@section('title', 'Profil Pimpinan')
@section('description', 'Profil Komandan, Wakil Komandan, dan pejabat utama '.setting('site_tagline', 'Puslatdiksarmil TNI Angkatan Laut').'.')
@section('og_image', $komandan->fotoUrl())

@section('content')
    <x-site.page-hero title="Profil Pimpinan" :crumbs="['Profil' => null, 'Profil Pimpinan' => null]" />

    {{-- Komandan + sambutan --}}
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-md-5 col-lg-4">
                    <div class="leader-card">
                        <div class="leader-photo"><img src="{{ $komandan->fotoUrl() }}" class="commander-photo-original" alt="Foto Komandan Puslatdiksarmil" width="900" height="1349" loading="lazy"></div>
                        <div class="info">
                            <div class="jabatan">{{ $komandan?->jabatan ?? 'Komandan' }}</div>
                            @if ($komandan->nama)<div class="nama">{{ $komandan->nama }}</div>@endif
                            @if ($komandan?->pangkat)<div class="small text-muted">{{ $komandan->pangkat }}</div>@endif
                        </div>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <div class="leader-message">
                    <span class="eyebrow mb-3">MENGABDI DENGAN HATI</span>
                    <h2 class="section-title mb-4">{{ $sambutan?->judul ?? 'Sambutan Komandan' }}</h2>
                    @if ($sambutan?->isi)
                        <div class="prose">{!! $sambutan->isi !!}</div>
                    @else
                        <x-site.empty message="Sambutan belum tersedia." />
                    @endif
                    @if ($komandan?->tugas)
                        <h3 class="h5 mt-4">Profil Singkat</h3>
                        <div class="prose">{!! $komandan->tugas !!}</div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Wakil Komandan --}}
    <section class="section section-alt">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-md-5 col-lg-4 order-md-2">
                    <div class="leader-card">
                        <img src="{{ media_url($wadan?->foto, 'img/avatar.svg') }}" alt="Foto Wakil Komandan" loading="lazy">
                        <div class="info">
                            <div class="jabatan">{{ $wadan?->jabatan ?? 'Wakil Komandan' }}</div>
                            @if ($wadan?->namaLengkap())<div class="nama">{{ $wadan->nama }}</div>@endif
                            @if ($wadan?->pangkat)<div class="small text-muted">{{ $wadan->pangkat }}</div>@endif
                        </div>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8 order-md-1">
                    <div class="leader-message">
                    <span class="eyebrow mb-3">KEPEMIMPINAN & PENGABDIAN</span>
                    <h2 class="section-title mb-4">Profil Wakil Komandan</h2>
                    @if ($wadan?->tugas)
                        <div class="prose">{!! $wadan->tugas !!}</div>
                    @else
                        <x-site.empty message="Profil belum tersedia." />
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pejabat utama --}}
    <section class="section">
        <div class="container">
            <x-site.section-head title="Pejabat Utama" :link="route('site.structure')" linkText="Struktur organisasi" />
            @if ($pejabat->isEmpty())
                <x-site.empty message="Belum ada data pejabat." />
            @else
                <div class="row g-3">
                    @foreach ($pejabat as $o)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <{{ $o->unit ? 'a' : 'div' }} @if ($o->unit) href="{{ route('site.units.show', $o->unit->slug) }}" @endif class="official-mini text-decoration-none">
                                <img src="{{ thumb_url($o->foto, 'img/avatar.svg') }}" alt="" loading="lazy">
                                <div class="min-w-0"><div class="j">{{ $o->jabatan }}</div><div class="n">{{ $o->namaLengkap() }}</div></div>
                            </{{ $o->unit ? 'a' : 'div' }}>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
