@php
    $path = $activity['path'] ?? null;
    $path = is_string($path) && in_array($path, $product->fotos ?? [], true) ? $path : null;
    $activityCaption = is_string($activity['caption'] ?? null) ? $activity['caption'] : '';
    $activityTitle = is_string($activity['judul'] ?? null) ? $activity['judul'] : '';
    $rowId = 'activity_'.$rowIndex;
@endphp
<div class="featured-activity-row" data-activity-row>
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h6 mb-0" data-activity-title>Kegiatan</h3>
        @unless ($path)<button type="button" class="btn btn-sm btn-outline-danger" data-remove-activity>Batalkan foto</button>@endunless
    </div>
    <img src="{{ $path ? thumb_url($path) : '' }}" data-original-src="{{ $path ? thumb_url($path) : '' }}" alt="Pratinjau foto kegiatan" class="featured-activity-preview" data-activity-preview @if (! $path) hidden @endif>
    @if ($path)<input type="hidden" name="kegiatan[{{ $rowIndex }}][path]" value="{{ $path }}">@endif
    <label class="form-label" for="{{ $rowId }}_foto">{{ $path ? 'Ganti foto kegiatan (opsional)' : 'Pilih foto kegiatan' }}</label>
    <input type="file" name="kegiatan[{{ $rowIndex }}][foto]" id="{{ $rowId }}_foto" accept="image/jpeg,image/png,image/webp" data-activity-file @if (! $path) required @endif class="form-control {{ $errors->has('kegiatan.'.$rowIndex.'.foto') ? 'is-invalid' : '' }}">
    @error('kegiatan.'.$rowIndex.'.foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @error('kegiatan.'.$rowIndex.'.path')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    <div class="form-text mb-3">JPG, PNG, atau WebP. Maksimal 5 MB per foto.</div>
    <div class="mb-3">
        <label class="form-label" for="{{ $rowId }}_judul">Judul kegiatan</label>
        <input type="text" name="kegiatan[{{ $rowIndex }}][judul]" id="{{ $rowId }}_judul" value="{{ $activityTitle }}" maxlength="200" placeholder="Contoh: Latihan Baris Berbaris" class="form-control {{ $errors->has('kegiatan.'.$rowIndex.'.judul') ? 'is-invalid' : '' }}">
        @error('kegiatan.'.$rowIndex.'.judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <label class="form-label" for="{{ $rowId }}_caption">Keterangan kegiatan / rilis berita</label>
    <textarea name="kegiatan[{{ $rowIndex }}][caption]" id="{{ $rowId }}_caption" rows="8" maxlength="200000" placeholder="Tulis keterangan atau rilis berita lengkap untuk kegiatan pada foto ini..." class="form-control {{ $errors->has('kegiatan.'.$rowIndex.'.caption') ? 'is-invalid' : '' }}">{{ $activityCaption }}</textarea>
    @error('kegiatan.'.$rowIndex.'.caption')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($path)
        <label class="form-check mt-3 mb-0">
            <input type="checkbox" name="hapus_fotos[]" value="{{ $path }}" class="form-check-input" data-delete-activity @checked(in_array($path, is_array(old('hapus_fotos')) ? old('hapus_fotos') : [], true))>
            <span class="form-check-label">Hapus foto kegiatan ini saat disimpan</span>
        </label>
    @endif
</div>
