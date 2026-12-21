@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('description', 'Bagan struktur organisasi '.setting('site_tagline', 'Puslatdiksarmil TNI Angkatan Laut').'.')

@section('content')
    <x-site.page-hero title="Struktur Organisasi" :crumbs="['Profil' => null, 'Struktur Organisasi' => null]" />
    <section class="section">
        <div class="container">
            <div class="organisation-chart" aria-label="Bagan struktur organisasi dari atas ke bawah">
                <ol class="organisation-leadership">
                    <li>
                        <article class="organisation-leader">
                            <img src="{{ $komandan->fotoUrl() }}" alt="{{ $komandan->namaLengkap() }}" loading="lazy" width="96" height="120">
                            <div><span class="organisation-role">{{ $komandan->jabatan ?: 'Komandan' }}</span><h2>{{ $komandan->nama ?: 'Nama belum tersedia' }}</h2>@if ($komandan->pangkat)<p>{{ $komandan->pangkat }}</p>@endif</div>
                        </article>
                    </li>
                    <li>
                        <article class="organisation-leader is-deputy">
                            <img src="{{ thumb_url($wadan?->foto, 'img/avatar.svg') }}" alt="" loading="lazy" width="80" height="100">
                            <div><span class="organisation-role">{{ $wadan?->jabatan ?: 'Wakil Komandan' }}</span><h2>{{ $wadan?->namaLengkap() ?: 'Nama belum tersedia' }}</h2></div>
                        </article>
                    </li>
                </ol>
                <div class="organisation-groups">
                    @foreach ($groups->filter(fn ($group) => $group['units']->isNotEmpty()) as $group)
                        <section class="organisation-group" aria-labelledby="organisation-group-{{ $loop->iteration }}">
                            <header><span class="organisation-group-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h2 id="organisation-group-{{ $loop->iteration }}">{{ $group['label'] }}</h2><span class="organisation-group-count">{{ $group['units']->count() }} satuan</span></header>
                            <div class="organisation-unit-grid">
                                @foreach ($group['units'] as $unit)
                                    @php $head = $unit->officials->first(); @endphp
                                    <a href="{{ route('site.units.show', $unit->slug) }}" class="organisation-unit">
                                        <img src="{{ thumb_url($head?->foto, 'img/avatar.svg') }}" alt="" loading="lazy" width="60" height="72">
                                        <span><strong>{{ $unit->name }}</strong>@if ($head?->jabatan)<span class="organisation-unit-role">{{ $head->jabatan }}</span>@endif @if ($head?->namaLengkap())<span class="organisation-unit-name">{{ $head->namaLengkap() }}</span>@endif</span>
                                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            </div>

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
