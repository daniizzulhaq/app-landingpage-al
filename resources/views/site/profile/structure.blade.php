@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('description', 'Bagan struktur organisasi '.setting('site_tagline', 'Puslatdiksarmil TNI Angkatan Laut').'.')

@section('content')
    <x-site.page-hero title="Struktur Organisasi" :crumbs="['Profil' => null, 'Struktur Organisasi' => null]" />
    <section class="section">
        <div class="container">
            <div class="org-board">
                <section class="org-tier is-lead" aria-labelledby="unsur-pimpinan">
                    <h2 id="unsur-pimpinan" class="org-tier-label"><span>Unsur Pimpinan</span></h2>
                    <ul class="org-row">
                        <li><x-site.org-card :official="$komandan" /></li>
                        @if ($wadan)<li><x-site.org-card :official="$wadan" /></li>@endif
                    </ul>
                </section>
                @foreach ($groups as $unsur => $group)
                    <section class="org-tier" aria-labelledby="unsur-{{ $unsur }}">
                        <h2 id="unsur-{{ $unsur }}" class="org-tier-label"><span>{{ $group['label'] }}</span></h2>
                        <ul class="org-row">
                            @foreach ($group['officials'] as $official)
                                <li><x-site.org-card :official="$official" /></li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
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
