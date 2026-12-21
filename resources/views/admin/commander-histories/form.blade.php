@extends('layouts.admin')
@section('title', $history->exists ? 'Ubah Riwayat Komandan' : 'Tambah Komandan')
@section('content')
    <x-admin.page-header :title="$history->exists ? 'Ubah Riwayat Komandan' : 'Tambah Komandan'" :back="route('admin.commander-histories.index')" />
    <form method="POST" action="{{ $history->exists ? route('admin.commander-histories.update', $history) : route('admin.commander-histories.store') }}" enctype="multipart/form-data">
        @csrf @if ($history->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-lg-8"><div class="card"><div class="card-body">
                <x-admin.input name="nama" label="Nama lengkap" :value="$history->nama" maxlength="150" required />
                <x-admin.input name="pangkat" label="Pangkat" :value="$history->pangkat" maxlength="100" />
                <x-admin.input name="jabatan" label="Jabatan" :value="$history->jabatan" maxlength="150" required />
                <div class="row"><x-admin.input type="number" name="tahun_mulai" label="Tahun mulai menjabat" :value="$history->tahun_mulai" min="1900" :max="now()->year + 1" required col="col-md-6 mb-3" /><x-admin.input type="number" name="tahun_selesai" label="Tahun akhir menjabat" :value="$history->tahun_selesai" min="1900" :max="now()->year + 1" help="Kosongkan jika masih menjabat." col="col-md-6 mb-3" /></div>
                <x-admin.textarea name="keterangan" label="Keterangan (opsional)" :value="$history->keterangan" rows="4" maxlength="5000" />
            </div></div></div>
            <div class="col-lg-4"><div class="card"><div class="card-body">
                <x-admin.image name="foto" label="Foto komandan" :current="$history->foto" placeholder="img/avatar.svg" />
                <x-admin.checkbox name="is_active" label="Tampilkan di halaman publik" :checked="$history->is_active" />
            </div></div></div>
        </div>
        <x-admin.form-actions :cancel="route('admin.commander-histories.index')" />
    </form>
@endsection
