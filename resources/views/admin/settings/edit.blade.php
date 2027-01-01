@extends('layouts.admin')
@section('title', 'Pengaturan')

@section('content')
    <x-admin.page-header title="Pengaturan Situs" />
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            @foreach ($groups as $group => $fields)
                @php $isAbout = $group === 'Mengenal Lebih Dekat (Beranda)'; @endphp
                <div @class(['col-12' => $isAbout, 'col-xl-6' => ! $isAbout]) id="settings-{{ Str::slug($group) }}">
                    <div class="card h-100">
                        <div class="card-header">{{ $group }}</div>
                        <div class="card-body">
                            @if ($group === 'RB/ZI')<p class="small">Untuk mengganti tulisan, mengunggah video, atau memilih sumber video, buka <a href="{{ route('admin.rbzi.edit') }}">Pengantar RB/ZI</a>.</p>@endif
                            @if ($isAbout)<p class="small text-muted">Ubah bagian bergambar dan pengantar “Mengenal Lebih Dekat” di beranda. Kolom teks yang dikosongkan menggunakan tulisan bawaan.</p>@endif
                            <div @class(['row' => $isAbout])>
                            @foreach ($fields as $key => $f)
                                @php $val = $values[$key] ?? config('homepage.'.$key); @endphp
                                <div @class(['col-md-6' => $isAbout && ! in_array($key, ['about_image', 'about_description']), 'col-12' => $isAbout && in_array($key, ['about_image', 'about_description'])])>
                                @switch($f['type'])
                                    @case('image')
                                        <x-admin.image :name="$key" :label="$f['label']" :current="$val" :placeholder="$key === 'about_image' ? site_logo_url() : config('homepage.'.$key, 'img/placeholder.svg')" :removable="$val !== config('homepage.'.$key)" :help="'Format JPG, PNG, atau WebP. Maks 5 MB. '.($f['help'] ?? '')" />
                                        @break
                                    @case('boolean')
                                        <x-admin.checkbox :name="$key" :label="$f['label']" :checked="$val === '1'"
                                                          help="Jika dimatikan, konten Admin Unit langsung tayang tanpa persetujuan." />
                                        @break
                                    @case('textarea')
                                        <x-admin.textarea :name="$key" :label="$f['label']" :value="$val" :rows="$f['rows'] ?? 3" :help="$f['help'] ?? null" />
                                        @break
                                    @case('editor')
                                        <x-admin.editor :name="$key" :label="$f['label']" :value="$val" height="180" />
                                        @break
                                    @default
                                        <x-admin.input :type="$f['type']" :name="$key" :label="$f['label']" :value="$val" :help="$f['help'] ?? null" />
                                @endswitch
                                </div>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="form-actions">
            <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Simpan Pengaturan</button>
        </div>
    </form>
@endsection
