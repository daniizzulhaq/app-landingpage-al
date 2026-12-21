@extends('layouts.public')
@section('title', 'Reformasi Birokrasi / Zona Integritas')
@section('description', 'Enam bidang Reformasi Birokrasi dan Zona Integritas, publikasi, serta survei kepuasan masyarakat.')

@section('content')
    <x-site.page-hero title="Reformasi Birokrasi & Zona Integritas" :crumbs="['RB/ZI' => null]" subtitle="Membangun tata kelola yang bersih, akuntabel, dan melayani melalui enam bidang perubahan." />
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center mb-5">
                <div class="col-lg-5">
                    <span class="eyebrow">{{ setting('rbzi_intro_eyebrow', config('rbzi.intro_eyebrow')) }}</span>
                    <h2 class="section-title mb-3 rbzi-intro-title">{{ setting('rbzi_intro_title', config('rbzi.intro_title')) }}</h2>
                    @if ($page?->isi)<div class="prose">{!! $page->isi !!}</div>@endif
                    <a href="{{ route('site.rbzi.survey') }}" class="btn btn-navy mt-3">Survei Kepuasan <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a>
                </div>
                <div class="col-lg-7">
                    @if ($page?->gambar)
                        <img src="{{ media_url($page->gambar) }}" class="img-fluid rounded-4 mb-3" alt="Reformasi Birokrasi dan Zona Integritas" loading="lazy">
                    @endif
                    @if ($videoUrl)
                        <div class="rbzi-video">
                            <video controls preload="none" poster="{{ $posterUrl }}" aria-label="Video pengantar RB/ZI">
                                <source src="{{ $videoUrl }}">
                                Browser Anda tidak mendukung pemutar video. <a href="{{ $videoUrl }}">Buka video RB/ZI</a>.
                            </video>
                        </div>
                        @if ($videoUrl === config('rbzi.video_url'))<p class="small text-muted mt-2 mb-0">Video pengantar RB/ZI · <a href="{{ config('rbzi.source_url') }}" target="_blank" rel="noopener">Sumber: Kodiklatal <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a></p>@endif
                    @endif
                </div>
            </div>
            <x-site.section-head title="Enam bidang perubahan" />
            <div class="row g-4 rbzi-area-grid">
                @foreach ($areas as $slug => $area)
                    @php $areaPage = $areaPages->get('rb_'.str_replace('-', '_', $slug)) ?? new \App\Models\Page; @endphp
                    <div class="col-md-6 col-xl-4 d-flex" style="--rbzi-icon-size: {{ $areaPage->rbziIconSize() }}px">
                        <a href="{{ route('site.rbzi.area', $slug) }}" class="rbzi-card rbzi-area-card">
                            <span class="rbzi-area-icon"><img src="{{ $areaPage->rbziIconUrl() }}" alt="" width="{{ $areaPage->rbziIconSize() }}" height="{{ $areaPage->rbziIconSize() }}" loading="lazy"></span>
                            <h3>{{ $area['title'] }}</h3>
                            <span class="rbzi-card-link">Selengkapnya <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section bg-light">
        <div class="container">
            <x-site.section-head title="Publikasi Zona Integritas" />
            @if ($posts->isNotEmpty())
                <div class="row g-4 mb-5">@foreach ($posts as $post)<div class="col-md-6 col-lg-4"><x-site.post-card :post="$post" /></div>@endforeach</div>
            @endif
            @include('site.partials.document-cards', ['documents' => $documents, 'emptyMessage' => 'Dokumen publikasi Zona Integritas belum tersedia.'])
            <div class="mt-4">{{ $documents->links() }}</div>
            <div class="rbzi-survey-callout mt-5">
                <div><span class="eyebrow">SUARA ANDA BERARTI</span><h2 class="h4 mb-2">Bantu kami meningkatkan kualitas layanan.</h2><p class="mb-0">Sampaikan penilaian dan masukan melalui survei kepuasan.</p></div>
                <a href="{{ route('site.rbzi.survey') }}" class="btn btn-gold flex-shrink-0">Isi Survei <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
@endsection
