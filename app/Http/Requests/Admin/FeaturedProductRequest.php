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
        $needsPhoto = $this->input('action') === 'publish' && (! $product?->foto || ! $remaining);

        return [
            'judul' => ['required', 'string', 'max:200'],
            'foto' => [$needsPhoto ? 'required_without:fotos' : 'nullable', ...self::IMAGE],
            'fotos' => ['nullable', 'array', 'max:20'],
            'fotos.*' => ['required', ...self::IMAGE],
            'kegiatan' => ['nullable', 'array', 'max:100'],
            'kegiatan.*' => ['required', 'array:path,foto,judul,caption'],
            'kegiatan.*.path' => ['nullable', 'string', 'distinct', Rule::in($product?->fotos ?? [])],
            'kegiatan.*.foto' => ['required_without:kegiatan.*.path', 'nullable', ...self::IMAGE],
            'kegiatan.*.judul' => ['nullable', 'string', 'max:200'],
            'kegiatan.*.caption' => ['nullable', 'string', 'max:200000'],
            'hapus_foto' => ['nullable', 'boolean'],
            'hapus_fotos' => ['nullable', 'array'],
            'hapus_fotos.*' => ['required', 'string', 'distinct', Rule::in($photos)],
            'caption' => ['nullable', 'string', 'max:500'],
            'isi' => ['nullable', 'string', 'max:200000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'action' => ['required', Rule::in(['draft', 'publish'])],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            if ($this->input('action') !== 'publish') {
                return;
            }
            $body = $this->input('isi');
            $text = is_string($body) ? html_entity_decode(strip_tags((string) Html::clean($body))) : '';
            if (preg_replace('/[\s\x{00A0}]+/u', '', $text) !== '') {
                return;
            }

            $product = $this->route('featured_product');
            $removed = $this->input('hapus_fotos', []);
            $removed = is_array($removed) ? array_filter($removed, 'is_string') : [];
            $captions = array_diff_key($product?->foto_captions ?? [], array_flip($removed));
            $activities = $this->input('kegiatan', []);
            foreach (is_array($activities) ? $activities : [] as $key => $activity) {
                if (! is_array($activity)) {
                    continue;
                }
                $path = $activity['path'] ?? null;
                if (is_string($path) && in_array($path, $removed, true)) {
                    continue;
                }
                if (is_string($path) && in_array($path, $product?->fotos ?? [], true)) {
                    $captions[$path] = $activity['caption'] ?? '';
                } elseif ($this->hasFile('kegiatan.'.$key.'.foto')) {
                    $captions[] = $activity['caption'] ?? '';
                }
            }
            foreach ($captions as $caption) {
                if (is_string($caption) && preg_replace('/[\s\x{00A0}]+/u', '', $caption) !== '') {
                    return;
                }
            }
            $validator->errors()->add('isi', 'Isi keterangan/rilis berita pada kegiatan atau rilis umum sebelum ditampilkan.');
        }];
    }

    public function attributes(): array
    {
        return ['judul' => 'produk unggulan', 'foto' => 'foto sampul', 'fotos' => 'foto kegiatan', 'fotos.*' => 'foto kegiatan', 'kegiatan' => 'kegiatan yang dilaksanakan', 'kegiatan.*.path' => 'foto kegiatan tersimpan', 'kegiatan.*.foto' => 'foto kegiatan', 'kegiatan.*.judul' => 'judul kegiatan', 'kegiatan.*.caption' => 'keterangan kegiatan/rilis berita', 'hapus_fotos.*' => 'foto yang dihapus', 'isi' => 'rilis umum', 'caption' => 'keterangan sampul'];
    }
}
