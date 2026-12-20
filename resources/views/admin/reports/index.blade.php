@extends('layouts.admin')
@section('title', 'Pelaporan Kegiatan Satuan')
@section('content')
    <x-admin.page-header title="Pelaporan Kegiatan Satuan" subtitle="Catat kegiatan satuan dan publikasikan dokumentasi foto atau video.">
        <a href="{{ route('admin.reports.create') }}" class="btn btn-primary">Buat laporan</a>
    </x-admin.page-header>
    <form class="row g-2 mb-4" method="GET">
        <div class="col-md-6"><label class="visually-hidden" for="report-search">Cari laporan</label><input id="report-search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul kegiatan"></div>
        <div class="col-md-4"><label class="visually-hidden" for="report-status">Status</label><select id="report-status" name="status" class="form-select"><option value="">Semua status</option>@foreach (\App\Models\ActivityReport::$statusLabels as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
    </form>
    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Kegiatan</th><th>Satuan</th><th>Dokumentasi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>@forelse ($reports as $report)
            <tr><td><a href="{{ route('admin.reports.edit', $report) }}" class="fw-semibold">{{ $report->judul }}</a><div class="small text-muted">{{ $report->categoryLabel() }} · {{ tgl($report->tanggal) }}</div></td>
                <td>{{ $report->unit?->name ?? 'Satuan tidak tersedia' }}</td><td>{{ count($report->photos ?? []) }} foto @if ($report->video_path || $report->youtube_url) · Video @endif</td>
                <td><x-admin.status :model="$report" /></td><td><a href="{{ route('admin.reports.edit', $report) }}" class="btn btn-sm btn-light">{{ auth()->user()->isSuperAdmin() && $report->status === 'pending' ? 'Tinjau' : 'Ubah' }}</a>
                @if ($report->isPublished())<a href="{{ route('site.reports.show', $report->slug) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Lihat</a>@endif
                <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" class="d-inline" data-confirm="Hapus laporan beserta dokumentasinya?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
        @empty <tr><td colspan="5" class="text-center text-muted p-5">Belum ada laporan kegiatan. Pilih Buat laporan untuk memulai.</td></tr> @endforelse</tbody>
    </table></div></div>
    <div class="mt-4">{{ $reports->links() }}</div>
@endsection
