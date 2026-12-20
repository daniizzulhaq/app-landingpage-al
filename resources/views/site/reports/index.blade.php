@extends('layouts.public')
@section('title', 'Pelaporan Kegiatan Satuan')
@section('description', 'Laporan kegiatan satuan Puslatdiksarmil dalam galeri foto dan video untuk masyarakat.')
@section('content')
    <x-site.page-hero title="Pelaporan Kegiatan Satuan" :crumbs="['Pelaporan Kegiatan' => null]" />
    <section class="section"><div class="container">
        <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center mb-4"><div><h2 class="h3">Kegiatan yang telah dilaksanakan</h2><p class="text-muted mb-0">Telusuri kegiatan satuan dan dokumentasi yang telah dipublikasikan.</p></div><a href="{{ route('admin.reports.create') }}" class="btn btn-outline-primary">Masuk untuk melaporkan kegiatan</a></div>
        <form method="GET" class="card-clean p-4 mb-5">
            <div class="row g-3">
                <div class="col-md-6 col-xl-3"><label for="q" class="form-label">Cari kegiatan</label><input name="q" id="q" class="form-control" value="{{ request('q') }}" placeholder="Nama kegiatan" maxlength="200"></div>
                <div class="col-md-6 col-xl-3"><label for="unit" class="form-label">Satuan</label><select name="unit_id" id="unit" class="form-select"><option value="">Semua satuan</option>@foreach ($units as $unit)<option value="{{ $unit->id }}" @selected((string) request('unit_id') === (string) $unit->id)>{{ $unit->name }}</option>@endforeach</select></div>
                <div class="col-md-6 col-xl-3"><label for="category" class="form-label">Jenis kegiatan</label><select name="kategori" id="category" class="form-select"><option value="">Semua kegiatan</option>@foreach (config('activities.groups') as $group => $categories)<optgroup label="{{ $group }}">@foreach ($categories as $key => $label)<option value="{{ $key }}" @selected(request('kategori') === $key)>{{ $label }}</option>@endforeach</optgroup>@endforeach</select></div>
                <div class="col-md-6 col-xl-3"><label for="media" class="form-label">Dokumentasi</label><select name="media" id="media" class="form-select"><option value="">Foto dan video</option><option value="foto" @selected(request('media') === 'foto')>Foto</option><option value="video" @selected(request('media') === 'video')>Video</option></select></div>
            </div>
            <div class="d-flex gap-3 align-items-center mt-3"><button class="btn btn-primary">Tampilkan kegiatan</button><a href="{{ route('site.reports.index') }}">Reset filter</a></div>
        </form>
        @if ($reports->isEmpty())<x-site.empty message="Belum ada laporan kegiatan yang sesuai. Laporan akan tampil setelah dipublikasikan." icon="bi-clipboard-data" />
        @else @include('site.reports._cards', ['reports' => $reports])<div class="mt-5">{{ $reports->links() }}</div> @endif
    </div></section>
@endsection
