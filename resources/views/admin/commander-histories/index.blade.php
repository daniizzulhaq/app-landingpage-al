@extends('layouts.admin')
@section('title', 'Komandan dari Masa ke Masa')
@section('content')
    <x-admin.page-header title="Komandan dari Masa ke Masa" subtitle="Simpan riwayat kepemimpinan berdasarkan masa jabatan.">
        <a href="{{ route('admin.commander-histories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Komandan</a>
    </x-admin.page-header>
    <p class="text-muted small">Saat terjadi pergantian, isi tahun akhir komandan sebelumnya lalu tambahkan komandan berikutnya. Profil Komandan pada beranda tetap dikelola melalui Pengaturan atau Pejabat.</p>
    <x-admin.filter placeholder="Cari nama komandan..." />
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Foto</th><th>Nama & jabatan</th><th>Masa jabatan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($histories as $history)
            <tr>
                <td><img src="{{ $history->fotoUrl() }}" alt="" class="table-thumb" loading="lazy"></td>
                <td><strong>{{ $history->pangkat }} {{ $history->nama }}</strong><div class="small text-muted">{{ $history->jabatan }}</div></td>
                <td>{{ $history->periodLabel() }}</td>
                <td><span class="badge {{ $history->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $history->is_active ? 'Tayang' : 'Disembunyikan' }}</span></td>
                <td class="td-actions"><a href="{{ route('admin.commander-histories.edit', $history) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah riwayat {{ $history->nama }}"><i class="bi bi-pencil"></i></a><x-admin.delete :action="route('admin.commander-histories.destroy', $history)" message="Hapus riwayat komandan ini?" /></td>
            </tr>
        @empty<x-admin.empty :colspan="5" />@endforelse
        </tbody>
    </table></div></div>
    <div class="mt-3">{{ $histories->links() }}</div>
@endsection
