@extends('layouts.public')
@section('title', 'Survei Kepuasan')
@section('description', 'Akses survei kepuasan masyarakat untuk peningkatan kualitas pelayanan.')
@section('content')
    <x-site.page-hero title="Survei Kepuasan" :crumbs="['RB/ZI' => route('site.rbzi.index'), 'Survei Kepuasan' => null]" subtitle="Penilaian Anda membantu peningkatan kualitas pelayanan dan pembangunan Zona Integritas." />
    <section class="section">
        <div class="container">
            @php $surveyUrl = setting('rbzi_survey_url', config('rbzi.survey_url')); @endphp
            <div class="detail-panel rbzi-survey-panel">
                <span class="quick-icon mb-4"><i class="bi bi-chat-square-heart" aria-hidden="true"></i></span>
                <span class="eyebrow">PARTISIPASI MASYARAKAT</span>
                <h2 class="section-title mb-3">{{ setting('rbzi_survey_title', 'Survei Kepuasan Masyarakat (SKM) Kodiklatal') }}</h2>
                <p class="text-muted">Silakan sampaikan penilaian dan masukan berdasarkan pengalaman Anda menerima layanan. Formulir survei akan terbuka pada tab baru.</p>
                @if ($surveyUrl)
                    <a href="{{ $surveyUrl }}" class="btn btn-navy mt-2" target="_blank" rel="noopener">Buka Formulir Survei <i class="bi bi-box-arrow-up-right ms-2" aria-hidden="true"></i></a>
                @else<x-site.empty message="Formulir survei belum tersedia." />@endif
                <p class="small text-muted mt-4 mb-0">Untuk pengaduan yang memerlukan tindak lanjut, gunakan <a href="{{ route('site.complaints') }}">kanal pengaduan</a>.</p>
            </div>
        </div>
    </section>
@endsection
