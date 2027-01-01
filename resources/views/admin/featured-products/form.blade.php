@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan')
@section('content')
    <x-admin.page-header :title="$product->exists ? 'Ubah Produk Unggulan' : 'Tambah Produk Unggulan'" :back="route('admin.featured-products.index')" />
    <form method="POST" action="{{ $product->exists ? route('admin.featured-products.update', $product) : route('admin.featured-products.store') }}" enctype="multipart/form-data" class="featured-product-form">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-lg-9"><div class="card"><div class="card-body p-md-4">
                <x-admin.input name="judul" label="Produk Unggulan" :value="$product->judul" required maxlength="200" help="Judul pokok untuk seluruh kegiatan di bawahnya." />
                <label class="form-label" for="f_featured_photo">Foto sampul</label>
                <label for="f_featured_photo" class="featured-upload-box mb-3">
                    <img src="{{ media_url($product->foto) }}" data-original-src="{{ $product->foto ? media_url($product->foto) : '' }}" alt="Pratinjau foto sampul" data-cover-preview @if (! $product->foto) hidden @endif>
                    <span data-cover-empty @if ($product->foto) hidden @endif><i class="bi bi-image" aria-hidden="true"></i><strong>Klik untuk memilih foto sampul</strong><small>JPG, PNG, atau WebP · Maksimal 5 MB</small></span>
                </label>
                <input type="file" id="f_featured_photo" name="foto" accept="image/jpeg,image/png,image/webp" aria-describedby="featured-photo-help" class="form-control @error('foto') is-invalid @enderror">
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div id="featured-photo-help" class="form-text mb-3">Foto sampul tampil paling atas. Pilih foto baru untuk mengganti sampul; foto kegiatan di bawah tetap tersimpan.</div>
                <x-admin.input name="caption" label="Keterangan sampul (opsional)" :value="$product->caption" maxlength="500" />
                <section class="featured-activity-editor mb-4" aria-labelledby="featured-activity-heading">
                    <h2 class="h5" id="featured-activity-heading">Kegiatan yang Dilaksanakan</h2>
                    <p class="small text-muted">Setiap kegiatan berisi satu foto, judul kegiatan, dan keterangan/rilis berita sendiri. Klik Tambah Kegiatan untuk menambahkan kegiatan berikutnya di bawah produk unggulan yang sama.</p>
                    @if ($errors->any())<p class="small text-muted">Jika ada foto baru yang belum tersimpan, pilih kembali berkas fotonya sebelum menyimpan.</p>@endif
                    @php
                        $activityRows = old('kegiatan', $product->activityPhotos());
                        $activityRows = is_array($activityRows) ? $activityRows : [];
                    @endphp
                    <div data-activity-rows>
                        @foreach ($activityRows as $rowIndex => $activity)
                            @if (is_array($activity))
                                @include('admin.featured-products._activity-row', ['rowIndex' => $rowIndex, 'activity' => $activity])
                            @endif
                        @endforeach
                    </div>
                    <p class="small text-muted" data-activity-empty @if ($activityRows) hidden @endif>Belum ada kegiatan. Klik tombol di bawah untuk menambahkan.</p>
                    <button type="button" class="btn btn-outline-primary" data-add-activity><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kegiatan</button>
                    <span class="visually-hidden" aria-live="polite" data-activity-status></span>
                    <template id="featured-activity-template">@include('admin.featured-products._activity-row', ['rowIndex' => '__INDEX__', 'activity' => []])</template>
                </section>
                <x-admin.editor name="isi" label="Rilis umum (opsional)" :value="$product->isi" height="280" help="Untuk tambahan penjelasan produk unggulan secara keseluruhan. Boleh dikosongkan jika keterangan/rilis berita sudah diisi pada kegiatan masing-masing." />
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
.featured-upload-box:hover{border-color:#163953;background:#eaf2f8}.featured-upload-box>img{width:100%;max-height:420px;object-fit:contain}.featured-upload-box>span{padding:40px 20px}.featured-upload-box i{display:block;font-size:46px;margin-bottom:12px}.featured-upload-box strong,.featured-upload-box small{display:block;margin-top:8px}.featured-product-form .quill-editor .ql-editor{font-size:18px;line-height:1.9}
.featured-activity-editor{border-top:1px solid #e1e8ef;padding-top:24px;margin-top:24px}.featured-activity-row{border:1px solid #dce5ed;border-radius:12px;background:#f8fafc;padding:18px;margin-bottom:16px;min-width:0}.featured-activity-preview{display:block;width:100%;max-height:280px;object-fit:contain;border-radius:8px;background:#edf3f8;margin-bottom:14px}.featured-activity-row:has([data-delete-activity]:checked){opacity:.55;border-color:#dc3545}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const input=document.getElementById('f_featured_photo');
    const cover=document.querySelector('[data-cover-preview]');
    const coverEmpty=document.querySelector('[data-cover-empty]');
    const rows=document.querySelector('[data-activity-rows]');
    const template=document.getElementById('featured-activity-template');
    const status=document.querySelector('[data-activity-status]');
    const urls=new Map();
    let sequence=0;
    function preview(fileInput,img){
        if(urls.has(fileInput)){URL.revokeObjectURL(urls.get(fileInput));urls.delete(fileInput);}
        const file=fileInput.files[0];
        if(file && ['image/jpeg','image/png','image/webp'].includes(file.type)){
            const url=URL.createObjectURL(file);urls.set(fileInput,url);img.src=url;img.hidden=false;
        }else{img.src=img.dataset.originalSrc || '';img.hidden=!img.dataset.originalSrc;}
    }
    input.addEventListener('change',function(){preview(input,cover);coverEmpty.hidden=!cover.hidden;});
    function updateRows(){
        const cards=rows.querySelectorAll('[data-activity-row]');
        cards.forEach((row,index)=>{row.querySelector('[data-activity-title]').textContent='Kegiatan '+(index+1);});
        document.querySelector('[data-activity-empty]').hidden=cards.length>0;
    }
    document.querySelector('[data-add-activity]').addEventListener('click',function(){
        let key;
        do{key='new_'+sequence++;}while(document.getElementById('activity_'+key+'_foto'));
        const holder=document.createElement('template');
        holder.innerHTML=template.innerHTML.replaceAll('__INDEX__',key);
        rows.appendChild(holder.content);
        updateRows();
        rows.lastElementChild.querySelector('input[type=file]').focus();
        status.textContent='Kolom foto kegiatan baru ditambahkan.';
    });
    rows.addEventListener('change',function(event){
        const fileInput=event.target.closest('[data-activity-file]');
        if(fileInput)preview(fileInput,fileInput.closest('[data-activity-row]').querySelector('[data-activity-preview]'));
    });
    rows.addEventListener('click',function(event){
        const button=event.target.closest('[data-remove-activity]');
        if(!button)return;
        const row=button.closest('[data-activity-row]');
        const fileInput=row.querySelector('input[type=file]');
        if(urls.has(fileInput)){URL.revokeObjectURL(urls.get(fileInput));urls.delete(fileInput);}
        row.remove();updateRows();status.textContent='Foto kegiatan baru dibatalkan.';
        document.querySelector('[data-add-activity]').focus();
    });
    updateRows();
    window.addEventListener('pagehide',function(){urls.forEach(url=>URL.revokeObjectURL(url));urls.clear();});
});
</script>
@endpush
