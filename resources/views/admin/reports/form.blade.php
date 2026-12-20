@extends('layouts.admin')
@section('title', $report->exists ? 'Ubah Laporan Kegiatan' : 'Buat Laporan Kegiatan')
@section('content')
    <x-admin.page-header :title="$report->exists ? 'Ubah Laporan Kegiatan' : 'Buat Laporan Kegiatan'" :back="route('admin.reports.index')" />
    @if ($report->catatan_revisi)<div class="alert alert-warning"><strong>Catatan revisi:</strong> {{ $report->catatan_revisi }}</div>@endif
    <div class="row g-4">
        <div class="col-lg-8">
            <form method="POST" action="{{ $report->exists ? route('admin.reports.update', $report) : route('admin.reports.store') }}" enctype="multipart/form-data">
                @csrf @if ($report->exists) @method('PUT') @endif
                <div class="card mb-4"><div class="card-header">Informasi kegiatan</div><div class="card-body">
                    <x-admin.input name="judul" label="Nama kegiatan" :value="$report->judul" maxlength="200" required />
                    @if (auth()->user()->isSuperAdmin())
                        <x-admin.select name="unit_id" label="Satuan pelaksana" :options="$units" :value="$report->unit_id" placeholder="Pilih satuan" required />
                    @else
                        <p><strong>Satuan pelaksana:</strong> {{ auth()->user()->unit?->name }}</p>
                    @endif
                    <div class="mb-3"><label for="kategori" class="form-label">Jenis kegiatan <span class="text-danger">*</span></label>
                        <select id="kategori" name="kategori" class="form-select" required><option value="">Pilih jenis kegiatan</option>
                            @foreach (config('activities.groups') as $group => $categories)<optgroup label="{{ $group }}">@foreach ($categories as $key => $label)<option value="{{ $key }}" @selected(old('kategori', $report->kategori) === $key)>{{ $label }}</option>@endforeach</optgroup>@endforeach
                        </select>
                    </div>
                    <x-admin.input name="tanggal" label="Tanggal kegiatan" type="date" :value="$report->tanggal?->format('Y-m-d')" required />
                    <x-admin.input name="lokasi" label="Lokasi kegiatan" :value="$report->lokasi" maxlength="255" />
                    <x-admin.textarea name="deskripsi" label="Uraian kegiatan dan hasil pelaksanaan" :value="$report->deskripsi" rows="7" maxlength="10000" required />
                </div></div>
                <div class="card mb-4"><div class="card-header">Dokumentasi untuk publik</div><div class="card-body">
                    <p class="text-muted">Tambahkan foto, video, atau keduanya. Dokumentasi laporan yang ditayangkan otomatis muncul pada galeri sesuai jenisnya.</p>
                    <label for="report-photos" class="form-label">Unggah foto</label>
                    <input id="report-photos" type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                    <p class="form-text">JPG, PNG, atau WebP. Maksimal 5 MB per foto dan 20 foto per laporan.</p>
                    @if ($report->photos)
                        <div class="row g-3 mb-4">@foreach ($report->photos as $path)<div class="col-6 col-md-4"><img src="{{ thumb_url($path) }}" class="img-fluid rounded" alt="Dokumentasi {{ $loop->iteration }}"><label class="form-check mt-2"><input type="checkbox" class="form-check-input" name="remove_photos[]" value="{{ $path }}" @checked(in_array($path, old('remove_photos', [])))><span class="form-check-label">Hapus foto ini</span></label></div>@endforeach</div>
                    @endif
                    <label for="report-video" class="form-label mt-3">Unggah video</label>
                    <input id="report-video" type="file" name="video" class="form-control" accept="video/mp4,video/webm">
                    <p class="form-text">MP4 atau WebM, maksimal 50 MB. Untuk video lebih besar, gunakan tautan YouTube.</p>
                    @if ($report->video_path)
                        <video controls preload="metadata" class="w-100 rounded mb-2" style="max-height:320px"><source src="{{ media_url($report->video_path) }}"></video>
                        <label class="form-check mb-3"><input type="checkbox" name="remove_video" value="1" class="form-check-input" @checked(old('remove_video'))><span class="form-check-label">Hapus video saat ini</span></label>
                    @endif
                    <x-admin.input name="youtube_url" label="Tautan video YouTube (opsional)" type="url" :value="$report->youtube_url" placeholder="https://www.youtube.com/watch?v=..." />
                    @if ($report->embedUrl())<div class="ratio ratio-16x9"><iframe src="{{ $report->embedUrl() }}" title="Pratinjau video kegiatan" loading="lazy" allowfullscreen></iframe></div>@endif
                </div></div>
                <div class="d-flex gap-2 flex-wrap mb-4"><a href="{{ route('admin.reports.index') }}" class="btn btn-light">Batal</a><button name="action" value="draft" class="btn btn-outline-primary">Simpan Draf</button><button name="action" value="submit" class="btn btn-primary">{{ $canPublish ? 'Simpan & Tayangkan' : 'Kirim untuk Persetujuan' }}</button></div>
            </form>
        </div>
        <aside class="col-lg-4">
            <div class="card"><div class="card-body"><h2 class="h5">Publikasi kegiatan satuan</h2><p>Lengkapi nama satuan, jenis kegiatan, tanggal, uraian, serta foto atau video kegiatan.</p><p class="mb-0">{{ $canPublish ? 'Pilih Simpan & Tayangkan untuk menerbitkan laporan ke halaman publik dan galeri.' : 'Laporan yang dikirim akan ditinjau admin sebelum ditayangkan kepada publik.' }}</p>@if ($report->exists)<div class="mt-3"><x-admin.status :model="$report" /></div>@endif</div></div>
            @if ($report->exists && $report->status === 'pending' && auth()->user()->isSuperAdmin())
                @include('admin.approval._actions', ['approve' => route('admin.reports.approve', $report), 'reject' => route('admin.reports.reject', $report), 'id' => 'report-'.$report->id])
            @endif
        </aside>
    </div>
@endsection
