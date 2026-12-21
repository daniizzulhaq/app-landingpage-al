@extends('layouts.admin')
@section('title', 'Ubah Halaman')

@section('content')
    <x-admin.page-header :title="'Ubah: '.$page->judul" :back="route('admin.pages.index', $page->isRbziArea() ? ['rbzi' => 1] : [])" />
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card"><div class="card-body">
                    <x-admin.input name="judul" label="Judul" :value="$page->judul" required />
                    <x-admin.editor name="isi" label="Isi halaman" :value="$page->isi" height="380" />
                </div></div>
            </div>
            <div class="col-lg-4">
                @if ($page->isRbziArea())
                    <div class="card mb-3">
                        <div class="card-header">Ikon kartu bidang RB/ZI</div>
                        <div class="card-body">
                            <x-admin.image name="icon_image" label="Gambar ikon bidang" :current="$page->icon_image" placeholder="img/zona-integritas.png" help="Unggah logo JPG, PNG, atau WebP, maks. 5 MB. PNG transparan disarankan. Hapus gambar untuk memakai logo Zona Integritas bawaan." />
                            <x-admin.input type="number" name="icon_size" label="Ukuran ikon (piksel)" :value="$page->rbziIconSize()" min="80" max="240" required help="80–240 piksel. Ukuran awal 150 piksel; tampilan ponsel menyesuaikan ruang yang tersedia." />
                            <a href="{{ route('site.rbzi.index') }}" target="_blank" rel="noopener">Lihat kartu bidang <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                @endif
                <div class="card"><div class="card-body">
                    <x-admin.image name="gambar" label="Gambar pendukung (opsional)" :current="$page->gambar" />
                    @if ($page->key === 'sambutan_komandan')
                        <div class="small text-muted">Foto Komandan diambil dari menu <b>Pejabat</b> (level Komandan).</div>
                    @endif
                </div></div>
            </div>
        </div>
        <x-admin.form-actions :cancel="route('admin.pages.index')" />
    </form>
@endsection
