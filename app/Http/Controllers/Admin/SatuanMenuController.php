<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SatuanMenuRequest;
use App\Models\Setting;
use App\Models\Unit;
use App\Support\SatuanNavigation;

class SatuanMenuController extends Controller
{
    public function edit()
    {
        return view('admin.satuan-menu.edit', [
            'menu' => SatuanNavigation::editable(),
            'units' => Unit::ordered()->get(),
        ]);
    }

    public function update(SatuanMenuRequest $request)
    {
        $data = $request->validated();
        $menu = [
            'label' => $data['label'],
            'visible' => (bool) $data['visible'],
            'groups' => collect($data['groups'])->map(fn ($group) => [
                'label' => $group['label'],
                'visible' => (bool) $group['visible'],
                'children' => collect($group['children'])->map(fn ($child) => [
                    'label' => $child['label'],
                    'unit_id' => (int) $child['unit_id'],
                    'visible' => (bool) $child['visible'],
                ])->values()->all(),
            ])->values()->all(),
        ];
        Setting::put(SatuanNavigation::SETTING_KEY, json_encode($menu, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        return redirect()->route('admin.satuan-menu.edit')->with('success', 'Menu Satuan berhasil disimpan. Perubahan sudah tampil di situs.');
    }
}
