@extends('layouts.public')
@section('title', 'Komandan dari Masa ke Masa')
@section('description', 'Riwayat komandan Puslatdiksarmil berdasarkan masa jabatan.')
@section('content')
    <x-site.page-hero title="Komandan dari Masa ke Masa" :crumbs="['Profil' => route('site.profile'), 'Komandan dari Masa ke Masa' => null]" subtitle="Jejak kepemimpinan dan pengabdian Puslatdiksarmil dari satu masa ke masa berikutnya." />
    <section class="section"><div class="container">
        @if ($histories->isEmpty())<x-site.empty message="Riwayat komandan belum tersedia." icon="bi-person-badge" />
        @else
            <ol class="commander-history-timeline">
                @foreach ($histories as $history)
                    <li class="commander-history-item">
                        <div class="commander-history-period"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $history->periodLabel() }}</div>
                        <article class="commander-history-card">
                            <img src="{{ $history->fotoUrl() }}" alt="{{ $history->nama }}" loading="lazy" width="120" height="150">
                            <div><span class="eyebrow">{{ $history->jabatan }}</span><h2>{{ $history->nama }}</h2>@if ($history->pangkat)<p class="commander-history-rank">{{ $history->pangkat }}</p>@endif @if ($history->keterangan)<p class="commander-history-description">{{ $history->keterangan }}</p>@endif</div>
                        </article>
                    </li>
                @endforeach
            </ol>
            <div class="mt-5">{{ $histories->links() }}</div>
        @endif
    </div></section>
@endsection
