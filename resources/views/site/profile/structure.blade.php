@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('description', 'Bagan struktur organisasi '.setting('site_tagline', 'Puslatdiksarmil TNI Angkatan Laut').'.')

@section('content')
    <x-site.page-hero title="Struktur Organisasi" :crumbs="['Profil' => null, 'Struktur Organisasi' => null]" />
    <section class="section">
        <div class="container">
            {{-- Pimpinan --}}
            <div class="org-top mb-4">
                <div class="org-node lead">
                    <img src="{{ $komandan->fotoUrl() }}" alt="{{ $komandan->namaLengkap() }}" loading="lazy">
                    <div class="role">{{ $komandan?->jabatan ?? 'Komandan' }}</div>
                    <div class="who">{{ $komandan?->namaLengkap() ?? '(diisi admin)' }}</div>
                </div>
                <div class="connector d-none d-lg-block"></div>
                <div class="org-node lead mt-3 mt-lg-0">
                    <img src="{{ thumb_url($wadan?->foto, 'img/avatar.svg') }}" alt="" loading="lazy">
                    <div class="role">{{ $wadan?->jabatan ?? 'Wakil Komandan' }}</div>
                    <div class="who">{{ $wadan?->namaLengkap() ?? '(diisi admin)' }}</div>
                </div>
                <div class="connector d-none d-lg-block"></div>
            </div>

            {{-- Unit per kelompok --}}
            <ul class="org-tree">
                <li>
                    <ul>
                        @foreach ($groups as $type => $group)
                            @continue($group['units']->isEmpty())
                            <li>
                                <span class="org-group-title">{{ $group['label'] }}</span>
                                <div class="org-units">
                                    @foreach ($group['units'] as $unit)
                                        @php $head = $unit->officials->first(); @endphp
                                        <div class="org-node">
                                            <img src="{{ thumb_url($head?->foto, 'img/avatar.svg') }}" alt="" loading="lazy">
                                            <a href="{{ route('site.units.show', $unit->slug) }}" class="min-w-0">
                                                <div class="role">{{ $unit->name }}</div>
                                                @if ($head)<div class="who">{{ $head->jabatan }}</div>@endif
                                                @if ($head?->namaLengkap())<div class="who text-truncate">{{ $head->namaLengkap() }}</div>@endif
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ul>

            @if ($bagan)
                <div class="mt-5">
                    <x-site.section-head title="Bagan Resmi" subtitle="Klik gambar untuk memperbesar." />
                    <a href="{{ media_url($bagan) }}" data-lightbox="bagan" data-caption="Bagan struktur organisasi" class="d-block article-cover border">
                        <img src="{{ media_url($bagan) }}" alt="Bagan struktur organisasi" loading="lazy" style="max-height:none;object-fit:contain;background:#fff">
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
