@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan')
@section('content')
    <x-admin.page-header :title="$product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan'" :back="route('admin.featured-products.index')" />
    <form method="POST" action="{{ $product->exists ? route('admin.featured-products.update', $product) : route('admin.featured-products.store') }}" enctype="multipart/form-data" class="featured-product-form">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-lg-9"><div class="card"><div class="card-body p-md-4">
                <x-admin.input name="judul" label="Judul foto / produk unggulan" :value="$product->judul" required maxlength="200" help="Judul ditampilkan di atas kotak foto." />
                <label class="form-label" for="f_featured_photo">Foto kegiatan</label>
                <label for="f_featured_photo" class="featured-upload-box mb-3">
                    <img src="{{ media_url($product->foto) }}" alt="Pratinjau foto kegiatan" data-featured-photo @if (! $product->foto) hidden @endif>
                    <span data-featured-empty @if ($product->foto) hidden @endif><i class="bi bi-image" aria-hidden="true"></i><strong>Klik untuk memilih foto kegiatan</strong><small>JPG, PNG, atau WebP · Maksimal 5 MB</small></span>
                </label>
                <input type="file" id="f_featured_photo" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror">
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text mb-3">Foto wajib diisi saat ditampilkan. Anda dapat menyimpan draf lebih dahulu.</div>
                @if ($product->foto)<x-admin.checkbox name="hapus_foto" label="Hapus foto saat ini" help="Jika tetap ingin menampilkan rilis, pilih foto pengganti." />@endif
                <x-admin.input name="caption" label="Keterangan singkat foto (opsional)" :value="$product->caption" maxlength="500" />
                <x-admin.editor name="isi" label="Isi rilis berita" :value="$product->isi" height="420" help="Tulis rilis selengkapnya. Bisa beberapa paragraf, subjudul, daftar, dan teks tebal. Rilis akan tampil dengan tulisan lebih besar di bawah foto." />
            </div></div></div>
            <div class="col-lg-3"><div class="card"><div class="card-body">
                <h2 class="h6">Publikasi</h2>
                <p class="small text-muted">Simpan draf selama rilis belum selesai. Pilih Simpan & Tampilkan jika foto dan berita sudah siap dibaca masyarakat.</p>
                <x-admin.input type="number" name="urutan" label="Urutan tampil" :value="$product->urutan ?? 0" min="0" max="9999" help="Angka lebih kecil ditampilkan lebih dahulu." />
                @if ($product->status === 'published')<a href="{{ $product->url() }}" class="btn btn-outline-primary w-100" target="_blank" rel="noopener">Lihat Rilis <i class="bi bi-box-arrow-up-right ms-1"></i></a>@endif
            </div></div></div>
        </div>
        <x-admin.form-actions :cancel="route('admin.featured-products.index')">
            <button type="submit" name="action" value="draft" class="btn btn-outline-primary"><i class="bi bi-save me-1"></i>Simpan Draf</button>
            <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="bi bi-send-check me-1"></i>Simpan & Tampilkan</button>
        </x-admin.form-actions>
    </form>
@endsection
@push('styles')
<style>
.featured-upload-box{display:grid;place-items:center;width:100%;min-height:260px;border:2px dashed #b9cbd9;border-radius:14px;background:#f3f7fb;cursor:pointer;overflow:hidden;text-align:center;color:#315d7e}
.featured-upload-box:hover{border-color:#163953;background:#eaf2f8}.featured-upload-box>img{width:100%;max-height:480px;object-fit:contain}.featured-upload-box>span{padding:40px 20px}.featured-upload-box i{display:block;font-size:46px;margin-bottom:12px}.featured-upload-box strong,.featured-upload-box small{display:block;margin-top:8px}.featured-product-form .quill-editor .ql-editor{font-size:18px;line-height:1.9}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const input=document.getElementById('f_featured_photo');const preview=document.querySelector('[data-featured-photo]');const empty=document.querySelector('[data-featured-empty]');let previewUrl=null;
    input.addEventListener('change',function(){if(!input.files.length)return;if(previewUrl)URL.revokeObjectURL(previewUrl);previewUrl=URL.createObjectURL(input.files[0]);preview.src=previewUrl;preview.hidden=false;empty.hidden=true;});
});
</script>
@endpush
