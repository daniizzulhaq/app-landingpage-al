<?php

namespace App\Support;

use App\Models\Official;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SatuanNavigation
{
    public const SETTING_KEY = 'satuan_menu';

    public static function editable(?Collection $units = null): array
    {
        $stored = json_decode((string) (Setting::allCached()[self::SETTING_KEY] ?? ''), true);
        if (is_array($stored) && isset($stored['label'], $stored['visible'], $stored['groups'])) {
            return $stored;
        }

        $units ??= Unit::all()->keyBy('id');
        $bySlug = $units->keyBy('slug');

        return [
            'label' => 'Satuan',
            'visible' => true,
            'groups' => collect(config('satuan_navigation'))->map(fn ($group) => [
                'label' => $group['label'],
                'visible' => true,
                'children' => collect($group['children'])->map(fn ($child) => [
                    'label' => $child[0],
                    'unit_id' => $bySlug->get($child[2])?->id,
                    'visible' => true,
                ])->all(),
            ])->all(),
        ];
    }

    /** Tautan selalu mengikuti slug terbaru; unit yang dihapus tidak ditampilkan. */
    public static function menu(): array
    {
        $units = Unit::select(['id', 'slug'])->get()->keyBy('id');
        $menu = self::editable($units);
        $groups = collect($menu['groups'])->filter(fn ($group) => $group['visible'])
            ->map(function ($group) use ($units) {
                $children = collect($group['children'])
                    ->filter(fn ($child) => $child['visible'] && $units->has($child['unit_id']))
                    ->map(fn ($child) => [$child['label'], '', $units[$child['unit_id']]->slug])->values()->all();

                return ['label' => $group['label'], 'children' => $children];
            })->filter(fn ($group) => count($group['children']) > 0)->values()->all();

        return ['label' => $menu['label'], 'visible' => (bool) $menu['visible'], 'groups' => $menu['visible'] ? $groups : []];
    }

    /** Lengkapi tujuan menu tanpa menimpa profil atau penugasan yang sudah diisi admin. */
    public static function fill(array $groups): void
    {
        DB::transaction(function () use ($groups) {
            $order = 0;
            foreach ($groups as $group) {
                foreach ($group['children'] as [$label, $position, $slug, $name, $type]) {
                    $unit = Unit::firstOrCreate(['slug' => $slug], [
                        'name' => $name, 'type' => $type, 'urutan' => ++$order,
                    ]);

                    Official::where('level', 'pejabat')->whereNull('unit_id')
                        ->whereIn('jabatan', [$position, $label])->update(['unit_id' => $unit->id]);
                }
            }
        });
    }
}
