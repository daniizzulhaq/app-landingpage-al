<?php

namespace App\Http\Requests\Admin;

use App\Support\Html;
use Illuminate\Validation\Rule;

class FeaturedProductRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        $product = $this->route('featured_product');
        $photos = $product?->photoPaths() ?? [];
        $removed = $this->input('hapus_fotos', []);
        $remaining = array_diff($photos, is_array($removed) ? array_filter($removed, 'is_string') : []);
        if ($this->boolean('hapus_foto')) {
            $remaining = array_diff($remaining, [$product?->foto]);
        }
        $needsPhoto = $this->input('action') === 'publish' && ! $remaining;

        return [
            'judul' => ['required', 'string', 'max:200'],
            'foto' => [$needsPhoto ? 'required_without:fotos' : 'nullable', ...self::IMAGE],
            'fotos' => ['nullable', 'array', 'max:20'],
            'fotos.*' => ['required', ...self::IMAGE],
            'hapus_foto' => ['nullable', 'boolean'],
            'hapus_fotos' => ['nullable', 'array'],
            'hapus_fotos.*' => ['required', 'string', 'distinct', Rule::in($photos)],
            'caption' => ['nullable', 'string', 'max:500'],
            'isi' => [$this->input('action') === 'publish' ? 'required' : 'nullable', 'string', 'max:200000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'action' => ['required', Rule::in(['draft', 'publish'])],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            if ($this->input('action') !== 'publish' || ! is_string($this->input('isi'))) {
                return;
            }
            $text = html_entity_decode(strip_tags((string) Html::clean($this->input('isi'))));
            if (preg_replace('/[\s\x{00A0}]+/u', '', $text) === '') {
                $validator->errors()->add('isi', 'Isi rilis berita wajib diisi sebelum ditampilkan.');
            }
        }];
    }

    public function attributes(): array
    {
        return ['judul' => 'judul produk unggulan', 'foto' => 'foto kegiatan', 'fotos' => 'foto kegiatan', 'fotos.*' => 'foto kegiatan', 'hapus_fotos.*' => 'foto yang dihapus', 'isi' => 'isi rilis berita', 'caption' => 'keterangan foto'];
    }
}
