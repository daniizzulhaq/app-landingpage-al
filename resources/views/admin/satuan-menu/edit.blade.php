@extends('layouts.admin')
@section('title', 'Menu Satuan')

@section('content')
    <x-admin.page-header title="Menu Satuan" subtitle="Atur nama, susunan, dan halaman tujuan menu Satuan.">
        <a href="{{ route('admin.units.create') }}" class="btn btn-outline-primary">Tambah Halaman Satuan</a>
        <a href="{{ route('admin.units.index') }}" class="btn btn-light">Kelola Isi Halaman</a>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.satuan-menu.update') }}" id="satuanMenuForm">
        @csrf
        @method('PUT')
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-7">
                        <label for="menuLabel" class="form-label">Nama menu utama</label>
                        <input id="menuLabel" class="form-control" type="text" name="label" value="{{ old('label', $menu['label']) }}" maxlength="60" required>
                    </div>
                    <div class="col-md-5 pb-md-2">
                        <input type="hidden" name="visible" value="0">
                        <label class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" name="visible" value="1" @checked(old('visible', $menu['visible']))>
                            <span class="form-check-label">Tampilkan menu di situs</span>
                        </label>
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">Gunakan tombol naik dan turun untuk mengatur urutan. Perubahan diterapkan setelah menekan Simpan Menu. Menghapus kelompok atau submenu tidak menghapus halaman satuannya.</p>
            </div>
        </div>

        <div id="satuanGroups" class="d-grid gap-4"></div>
        <p id="satuanGroupsEmpty" class="text-muted border rounded p-4 text-center" hidden>Belum ada kelompok menu. Tambahkan kelompok untuk mulai menyusun menu Satuan.</p>
        <div class="d-flex flex-wrap gap-2 my-4">
            <button type="button" class="btn btn-outline-primary" id="addSatuanGroup">Tambah Kelompok</button>
            <button type="submit" class="btn btn-primary" id="saveSatuanMenu" disabled>Simpan Menu</button>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light">Lihat Situs</a>
        </div>
        <noscript><p class="text-danger">Aktifkan JavaScript untuk menyunting menu.</p></noscript>
    </form>

    <template id="satuanGroupTemplate">
        <section class="card" data-menu-group>
            <div class="card-header d-flex flex-wrap align-items-center gap-2">
                <h2 class="h6 mb-0 me-auto" data-group-heading>Kelompok</h2>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-action="group-up" aria-label="Naikkan kelompok">Naik</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-action="group-down" aria-label="Turunkan kelompok">Turun</button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-action="group-remove">Hapus Kelompok</button>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label d-block">Nama kelompok
                            <input type="text" class="form-control mt-2" data-group-field="label" maxlength="120" required>
                        </label>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <input type="hidden" value="0" data-group-field="visible">
                        <label class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" value="1" data-group-field="visible">
                            <span class="form-check-label">Tampilkan kelompok</span>
                        </label>
                    </div>
                </div>
                <div class="d-grid gap-3" data-group-children></div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-3" data-action="child-add">Tambah Submenu</button>
            </div>
        </section>
    </template>

    <template id="satuanChildTemplate">
        <div class="border rounded p-3 bg-light" data-menu-child>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="small fw-semibold me-auto" data-child-heading>Submenu</span>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-action="child-up" aria-label="Naikkan submenu">Naik</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-action="child-down" aria-label="Turunkan submenu">Turun</button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-action="child-remove">Hapus</button>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label d-block">Nama submenu
                        <input type="text" class="form-control mt-2" data-child-field="label" maxlength="150" required>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="form-label d-block">Halaman tujuan
                        <select class="form-select mt-2" data-child-field="unit_id" required>
                            <option value="">Pilih halaman satuan</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" data-edit-url="{{ route('admin.units.edit', $unit) }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-2">
                <input type="hidden" value="0" data-child-field="visible">
                <label class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" value="1" data-child-field="visible">
                    <span class="form-check-label">Tampilkan submenu</span>
                </label>
                <a class="btn btn-sm btn-outline-primary ms-auto" data-edit-unit hidden>Ubah Isi Halaman</a>
            </div>
        </div>
    </template>

    <script type="application/json" id="satuanMenuInitial">@json(old('groups', $menu['groups']))</script>
@endsection

@push('scripts')
    <script src="{{ asset('js/satuan-menu-admin.js') }}?v=1"></script>
@endpush
