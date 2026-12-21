@extends('layouts.admin')
@section('title', request()->boolean('rbzi') ? 'Bidang & Ikon RB/ZI' : 'Halaman Statis')

@section('content')
    <x-admin.page-header :title="request()->boolean('rbzi') ? 'Bidang & Ikon RB/ZI' : 'Halaman Statis'" subtitle="Kelola profil, satuan, pengantar RB/ZI, dan enam bidang perubahan.">
        <a href="{{ route('admin.pages.index', request()->boolean('rbzi') ? [] : ['rbzi' => 1]) }}" class="btn btn-outline-primary">{{ request()->boolean('rbzi') ? 'Semua Halaman' : 'Bidang & Ikon RB/ZI' }}</a>
    </x-admin.page-header>
    @if (request()->boolean('rbzi'))<div class="alert alert-info">Klik <b>Ubah</b> untuk mengunggah logo bidang, mengatur ukuran ikon, dan menyunting isi halaman.</div>@endif
    <p class="text-muted">Foto dan sambutan Komandan dapat diubah melalui <a href="{{ route('admin.settings.edit') }}">Pengaturan Situs</a>.</p>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Halaman</th><th class="d-none d-md-table-cell">Kunci</th><th class="d-none d-md-table-cell">Terakhir diubah</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                @forelse ($pages as $page)
                    <tr>
                        <td class="fw-semibold">
                            @if ($page->isRbziArea())<img src="{{ $page->rbziIconUrl() }}" alt="" width="52" height="52" class="me-2" style="object-fit:contain" loading="lazy">@endif
                            {{ $page->judul }}
                            @if (! $page->isi)<div class="small text-warning">Belum diisi</div>@endif
                        </td>
                        <td class="d-none d-md-table-cell"><code>{{ $page->key }}</code></td>
                        <td class="d-none d-md-table-cell">{{ tgl($page->updated_at, 'D MMM YYYY HH:mm') }}</td>
                        <td class="td-actions">
                            <a href="{{ $page->key === 'rb_zi' ? route('admin.rbzi.edit') : route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Ubah</a>
                        </td>
                    </tr>
                @empty
                    <x-admin.empty :colspan="4" />
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
