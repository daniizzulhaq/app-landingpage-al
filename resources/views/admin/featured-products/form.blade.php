@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan')
@section('content')
    <x-admin.page-header :title="$product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan'" :back="route('admin.featured-products.index')" />
    <form method="POST" action="{{ $product->exists ? route('admin.featured-products.update', $product) : route('admin.featured-products.store') }}" enctype="multipart/form-data" class="featured-product-form">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-lg-9"><div class="card"><div class="card-body p-md-4">
                <x-admin.input name="judul" label="Judul foto / produk unggulan" :value="$product->judul" required maxlength="200" help="Judul ditampilkan di atas kotak foto." />
                @if ($product->photoPaths())
                    <div class="form-label">Foto tersimpan</div>
                    <div class="featured-photo-grid mb-3">
                        @foreach ($product->photoPaths() as $photo)
                            <div class="featured-photo-card">
                                <a href="{{ media_url($photo) }}" target="_blank" rel="noopener"><img src="{{ thumb_url($photo) }}" alt="Foto kegiatan {{ $loop->iteration }}"></a>
                                <label class="form-check m-2">
                                    <input type="checkbox" name="hapus_fotos[]" value="{{ $photo }}" class="form-check-input" @checked(in_array($photo, old('hapus_fotos', []) ?? [], true))>
                                    <span class="form-check-label">Hapus foto {{ $loop->iteration }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                <label class="form-label" for="f_featured_photo">{{ $product->photoPaths() ? 'Tambah foto kegiatan' : 'Foto kegiatan' }}</label>
                <label for="f_featured_photo" class="featured-upload-box mb-3">
                    <span><i class="bi bi-images" aria-hidden="true"></i><strong>Klik untuk memilih beberapa foto kegiatan</strong><small>JPG, PNG, atau WebP · Maksimal 5 MB per foto, 20 foto sekali upload</small></span>
                </label>
                <input type="file" id="f_featured_photo" name="fotos[]" multiple accept="image/jpeg,image/png,image/webp" aria-describedby="featured-photo-help" class="form-control {{ $errors->hasAny(['foto', 'fotos', 'fotos.*']) ? 'is-invalid' : '' }}">
                @foreach (['foto', 'fotos', 'fotos.*', 'hapus_fotos', 'hapus_fotos.*'] as $field)
                    @foreach ($errors->get($field) as $messages)
                        @foreach ((array) $messages as $message)<div class="text-danger small mt-1">{{ $message }}</div>@endforeach
                    @endforeach
                @endforeach
                <div id="featured-photo-help" class="form-text mb-3">Bisa pilih banyak foto sekaligus. Foto baru ditambahkan ke foto tersimpan. Minimal satu foto untuk ditampilkan; foto pertama menjadi sampul.</div>
                <p class="small text-muted" data-featured-photo-count aria-live="polite"></p>
                <div class="featured-photo-grid mb-3" data-featured-previews></div>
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
.featured-upload-box:hover{border-color:#163953;background:#eaf2f8}.featured-upload-box>span{padding:40px 20px}.featured-upload-box i{display:block;font-size:46px;margin-bottom:12px}.featured-upload-box strong,.featured-upload-box small{display:block;margin-top:8px}.featured-product-form .quill-editor .ql-editor{font-size:18px;line-height:1.9}
.featured-photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,180px),1fr));gap:12px}.featured-photo-card{min-width:0;border:1px solid #dce5ed;border-radius:10px;overflow:hidden;background:#f8fafc}.featured-photo-card img{display:block;width:100%;height:150px;object-fit:cover}.featured-photo-card:has(input:checked){opacity:.55;border-color:#dc3545}.featured-photo-name{padding:8px;font-size:13px;overflow-wrap:anywhere}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const input=document.getElementById('f_featured_photo');
    const previews=document.querySelector('[data-featured-previews]');
    const count=document.querySelector('[data-featured-photo-count]');
    let previewUrls=[];
    function clearPreviews(){previewUrls.forEach(url=>URL.revokeObjectURL(url));previewUrls=[];previews.replaceChildren();}
    input.addEventListener('change',function(){
        clearPreviews();
        count.textContent=input.files.length ? input.files.length+' foto baru dipilih.' : '';
        Array.from(input.files).forEach(function(file){
            const card=document.createElement('div');card.className='featured-photo-card';
            if(['image/jpeg','image/png','image/webp'].includes(file.type)){
                const img=document.createElement('img');const url=URL.createObjectURL(file);previewUrls.push(url);img.src=url;img.alt='Pratinjau '+file.name;card.appendChild(img);
            }
            const name=document.createElement('div');name.className='featured-photo-name';name.textContent=file.name;card.appendChild(name);previews.appendChild(card);
        });
    });
    window.addEventListener('pagehide',clearPreviews);
});
</script>
@endpush
