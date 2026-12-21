@extends('layouts.public')
@section('title', 'Satuan Kerja')
@section('description', 'Daftar departemen, sekolah, dan staf di lingkungan '.setting('site_tagline', 'Puslatdiksarmil TNI Angkatan Laut').'.')

@section('content')
    <x-site.page-hero title="Satuan Kerja" :crumbs="['Profil' => null, 'Satuan Kerja' => null]"
                      subtitle="Departemen, sekolah, dan staf beserta tugas dan layanannya." />
    <section class="section">
        <div class="container">
            <div class="mb-5">
                <x-site.section-head title="Satuan Kodiklatal" />
                <div class="row g-3">
                    @foreach (config('satuan') as $slug => $related)
                        <div class="col-sm-6 col-lg-4"><a href="{{ route('site.related-units.show', $slug) }}" class="quick-card"><span class="quick-icon"><i class="bi bi-building" aria-hidden="true"></i></span><span class="min-w-0"><span class="t d-block">{{ $related['name'] }}</span><span class="d">{{ $related['description'] }}</span></span></a></div>
                    @endforeach
                </div>
            </div>
            @php $labels = App\Models\Unit::TYPES; @endphp
            @foreach ($groups as $type => $units)
                @continue($units->isEmpty())
                <div class="mb-5">
                    <x-site.section-head :title="$labels[$type]" />
                    @if ($units->isEmpty())
                        <x-site.empty message="Belum ada data." />
                    @else
                        <div class="row g-3">
                            @foreach ($units as $unit)
                                <div class="col-sm-6 col-lg-4">
                                    <a href="{{ route('site.units.show', $unit->slug) }}" class="quick-card">
                                        <span class="quick-icon"><i class="bi bi-diagram-3"></i></span>
                                        <span class="min-w-0"><span class="t d-block">{{ $unit->name }}</span><span class="d">{{ $unit->deskripsi }}</span></span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
            <div class="info-box d-flex flex-wrap align-items-center gap-3">
                <i class="bi bi-geo-alt fs-3 text-warning"></i>
                <div class="flex-grow-1"><div class="fw-bold text-navy">Mengenal sekolah pendidikan</div><div class="small text-muted">Lihat profil dan informasi sekolah pendidikan Puslatdiksarmil.</div></div>
                <a href="{{ route('site.schools') }}" class="btn btn-navy">Sekolah Pendidikan</a>
            </div>
        </div>
    </section>
@endsection
