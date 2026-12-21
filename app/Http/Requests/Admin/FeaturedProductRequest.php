<?php

namespace App\Http\Requests\Admin;

use App\Support\Html;
use Illuminate\Validation\Rule;

class FeaturedProductRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        $product = $this->route('featured_product');
        $needsPhoto = $this->input('action') === 'publish' && (! $product?->foto || $this->boolean('hapus_foto'));

        return [
            'judul' => ['required', 'string', 'max:200'],
            'foto' => [$needsPhoto ? 'required' : 'nullable', ...self::IMAGE],
            'hapus_foto' => ['nullable', 'boolean'],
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
        return ['judul' => 'judul produk unggulan', 'foto' => 'foto kegiatan', 'isi' => 'isi rilis berita', 'caption' => 'keterangan foto'];
    }
}
