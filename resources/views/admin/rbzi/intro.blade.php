@extends('layouts.admin')
@section('title', 'Pengantar RB/ZI')
@section('content')
    <x-admin.page-header title="Pengantar RB/ZI" subtitle="Ubah tulisan dan video yang tampil di atas enam bidang perubahan.">
        <a href="{{ route('site.rbzi.index') }}" class="btn btn-outline-primary" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat Halaman</a>
    </x-admin.page-header>
    <form method="POST" action="{{ route('admin.rbzi.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-lg-7"><div class="card"><div class="card-header">Tulisan pengantar</div><div class="card-body">
                <x-admin.input name="rbzi_intro_eyebrow" label="Label kecil" :value="setting('rbzi_intro_eyebrow', config('rbzi.intro_eyebrow'))" required maxlength="100" help="Contoh: KOMITMEN INTEGRITAS" />
                <x-admin.textarea name="rbzi_intro_title" label="Judul pengantar" :value="setting('rbzi_intro_title', config('rbzi.intro_title'))" rows="2" required maxlength="200" help="Enter membuat baris baru pada judul." />
                <x-admin.editor name="isi" label="Isi pengantar" :value="$page?->isi" height="300" />
            </div></div></div>
            <div class="col-lg-5"><div class="card"><div class="card-header">Video di samping pengantar</div><div class="card-body">
                <x-admin.select name="rbzi_video_source" label="Sumber video" :options="['url' => 'Tautan video MP4 / WebM', 'upload' => 'Unggah video sendiri', 'hidden' => 'Sembunyikan video']" :value="setting('rbzi_video_source', 'url')" required />
                <div data-video-source="url">
                    <x-admin.input type="url" name="rbzi_video_url" label="Tautan berkas video" :value="setting('rbzi_video_url', config('rbzi.video_url'))" help="Gunakan URL langsung MP4/WebM. Kosongkan untuk video bawaan Kodiklatal." />
                </div>
                <div data-video-source="upload" class="mb-3">
                    <label for="rbzi_video_file" class="form-label">Unggah video</label>
                    <input type="file" name="rbzi_video_file" id="rbzi_video_file" class="form-control @error('rbzi_video_file') is-invalid @enderror" accept="video/mp4,video/webm">
                    @error('rbzi_video_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">MP4 atau WebM, maks. 50 MB, mengikuti batas unggah server.</div>
                    @if (setting('rbzi_video_file'))
                        <p class="small text-success mt-2 mb-1">Video unggahan sudah tersimpan. Pilih berkas baru untuk menggantinya.</p>
                        <x-admin.checkbox name="hapus_rbzi_video_file" label="Hapus video unggahan yang tersimpan" />
                    @endif
                </div>
                <x-admin.image name="rbzi_poster_file" label="Gambar sampul video" :current="setting('rbzi_poster_file')" help="JPG/PNG/WebP, maks. 5 MB. Gambar ini tampil sebelum video diputar." />
                <x-admin.input type="url" name="rbzi_video_poster" label="Atau tautan gambar sampul" :value="setting('rbzi_video_poster', config('rbzi.video_poster'))" help="Sampul unggahan dipakai terlebih dahulu jika tersedia." />
                @if ($videoUrl)
                    <label class="form-label">Video yang sedang ditampilkan</label>
                    <video controls preload="none" poster="{{ $posterUrl }}" class="w-100 rounded" aria-label="Pratinjau video tersimpan"><source src="{{ $videoUrl }}"></video>
                @endif
            </div></div></div>
        </div>
        <x-admin.form-actions :cancel="route('admin.dashboard')" />
    </form>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.querySelector('[name="rbzi_video_source"]');
    const update = function () { document.querySelectorAll('[data-video-source]').forEach(function (element) { element.hidden = element.dataset.videoSource !== select.value; }); };
    select.addEventListener('change', update);
    update();
});
</script>
@endpush
