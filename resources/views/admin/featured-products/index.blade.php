@extends('layouts.admin')
@section('title', 'Produk Unggulan')
@section('content')
    <x-admin.page-header title="Produk Unggulan" subtitle="Kelola judul, foto kegiatan, keterangan, dan rilis berita.">
        <a href="{{ route('admin.featured-products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Produk Unggulan</a>
    </x-admin.page-header>
    <x-admin.filter placeholder="Cari judul produk unggulan...">
        <div class="col-6 col-md-3"><select name="status" class="form-select" aria-label="Status"><option value="">Semua status</option><option value="draft" @selected(request('status') === 'draft')>Draf</option><option value="published" @selected(request('status') === 'published')>Tayang</option></select></div>
    </x-admin.filter>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Foto kegiatan</th><th>Judul</th><th>Status</th><th>Urutan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td><img src="{{ thumb_url($product->foto) }}" alt="" class="table-thumb" loading="lazy"><div class="small text-muted mt-1">{{ count($product->photoPaths()) }} foto</div></td>
                <td><strong>{{ $product->judul }}</strong>@if ($product->caption)<div class="small text-muted">{{ Str::limit($product->caption, 90) }}</div>@endif</td>
                <td><span class="badge {{ $product->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status === 'published' ? 'Tayang' : 'Draf' }}</span></td>
                <td>{{ $product->urutan }}</td>
                <td class="td-actions">
                    @if ($product->status === 'published')<a href="{{ $product->url() }}" class="btn btn-sm btn-light" target="_blank" rel="noopener" aria-label="Lihat {{ $product->judul }}"><i class="bi bi-box-arrow-up-right"></i></a>@endif
                    <a href="{{ route('admin.featured-products.edit', $product) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah {{ $product->judul }}"><i class="bi bi-pencil"></i></a>
                    <x-admin.delete :action="route('admin.featured-products.destroy', $product)" message="Hapus produk unggulan beserta fotonya?" />
                </td>
            </tr>
        @empty<x-admin.empty :colspan="5" />@endforelse
        </tbody>
    </table></div></div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
