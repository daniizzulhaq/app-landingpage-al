<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SatuanMenuRequest extends SuperAdminRequest
{
    protected function prepareForValidation(): void
    {
        $groups = $this->input('groups', []);
        if (is_array($groups)) {
            $groups = array_map(fn ($group) => is_array($group)
                ? array_replace($group, ['children' => $group['children'] ?? []]) : $group, $groups);
        }
        $this->merge(['groups' => $groups]);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:60'],
            'visible' => ['required', 'boolean'],
            'groups' => ['present', 'array', 'max:20'],
            'groups.*' => ['array:label,visible,children'],
            'groups.*.label' => ['required', 'string', 'max:120'],
            'groups.*.visible' => ['required', 'boolean'],
            'groups.*.children' => ['present', 'array', 'max:40'],
            'groups.*.children.*' => ['array:label,unit_id,visible'],
            'groups.*.children.*.label' => ['required', 'string', 'max:150'],
            'groups.*.children.*.unit_id' => ['required', 'integer', Rule::exists('units', 'id')],
            'groups.*.children.*.visible' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $groups = $this->input('groups', []);
            if (is_array($groups) && collect($groups)->sum(fn ($group) => is_array($group) && is_array($group['children'] ?? null) ? count($group['children']) : 0) > 150) {
                $validator->errors()->add('groups', 'Jumlah submenu maksimal 150.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'label' => 'nama menu utama',
            'groups.*.label' => 'nama kelompok',
            'groups.*.children.*.label' => 'nama submenu',
            'groups.*.children.*.unit_id' => 'halaman satuan tujuan',
        ];
    }
}
