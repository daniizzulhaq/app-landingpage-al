<?php

namespace App\Http\Requests\Admin;

class PageRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        $isArea = $this->route('page')?->isRbziArea();

        return [
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['nullable', 'string', 'max:100000'],
            'gambar' => ['nullable', ...self::IMAGE],
            'hapus_gambar' => ['nullable', 'boolean'],
            'icon_image' => $isArea ? ['nullable', ...self::IMAGE] : ['prohibited'],
            'hapus_icon_image' => $isArea ? ['nullable', 'boolean'] : ['prohibited'],
            'icon_size' => $isArea ? ['sometimes', 'required', 'integer', 'min:80', 'max:240'] : ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return ['icon_image' => 'gambar ikon bidang', 'icon_size' => 'ukuran ikon'];
    }
}
