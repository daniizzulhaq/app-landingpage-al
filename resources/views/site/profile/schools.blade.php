@extends('layouts.public')
@section('title', 'Sekolah Pendidikan')
@section('description', 'Profil dan informasi sekolah pendidikan di lingkungan '.setting('site_name', 'PUSLATDIKSARMIL KODIKLATAL').'.')

@section('content')
    <x-site.page-hero title="Sekolah Pendidikan" :crumbs="['Profil' => null, 'Sekolah Pendidikan' => null]"
                      subtitle="Kenali sekolah pendidikan perwira, bintara, dan tamtama di Puslatdiksarmil." />
    <section class="section">
        <div class="container">
            <form method="GET" class="filter-bar" role="search">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" id="schoolSearch" value="{{ $q }}" class="form-control" placeholder="Cari nama Sekolah..." aria-label="Cari nama Sekolah" autocomplete="off">
                    <button class="btn btn-navy">Cari</button>
                </div>
            </form>

            @if ($schools->isEmpty())
                <x-site.empty message="{{ $q ? 'Sekolah dengan nama tersebut tidak ditemukan.' : 'Belum ada data Sekolah.' }}" icon="bi-geo-alt" />
            @else
                <div class="row g-4">
                    @foreach ($schools as $p)
                        @php $kaschool = $p->officials->first(); @endphp
                        <div class="col-md-6 col-lg-4" data-school="{{ Str::lower($p->name) }}">
                            <div class="card-clean">
                                <div class="card-media"><img src="{{ thumb_url($p->foto) }}" alt="" loading="lazy"></div>
                                <div class="card-body-clean">
                                    <h2 class="card-title-clean h5">{{ $p->name }}</h2>
                                    @if ($kaschool)<div class="small text-muted mb-2"><i class="bi bi-person-badge me-1"></i>{{ $kaschool->jabatan }}: {{ $kaschool->namaLengkap() }}</div>@endif
                                    <ul class="list-unstyled small mb-3">
                                        <li class="mb-1"><i class="bi bi-geo-alt text-warning me-2"></i>{{ $p->alamat ?: 'Alamat belum tersedia' }}</li>
                                        <li class="mb-1"><i class="bi bi-telephone text-warning me-2"></i>@if ($p->telepon)<a href="{{ tel_link($p->telepon) }}">{{ $p->telepon }}</a>@else Telepon belum tersedia @endif</li>
                                        @if ($p->wilayah_pelayanan)<li><i class="bi bi-map text-warning me-2"></i>{{ Str::limit($p->wilayah_pelayanan, 120) }}</li>@endif
                                    </ul>
                                    <div class="d-flex gap-2 mt-auto">
                                        <a href="{{ $p->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-navy btn-sm flex-grow-1"><i class="bi bi-sign-turn-right me-1"></i>Petunjuk Arah</a>
                                        <a href="{{ route('site.units.show', $p->slug) }}" class="btn btn-outline-navy btn-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <x-site.empty id="schoolEmpty" class="d-none mt-3" message="Sekolah dengan nama tersebut tidak ditemukan." icon="bi-geo-alt" />
            @endif
        </div>
    </section>
@endsection
