<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Unit;
use App\Support\OrganizationStructure;
use App\Support\SatuanNavigation;
use Illuminate\Database\Seeder;

class NavalContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('naval.units') as $slug => $data) {
            $unit = Unit::firstOrCreate(['slug' => $slug], [
                'type' => $data['type'], 'name' => $data['name'],
                'deskripsi' => $data['description'], 'tugas_pokok' => '<p>'.$data['description'].'</p>',
                'urutan' => array_search($slug, array_keys(config('naval.units'))) + 1,
            ]);
        }
        foreach (config('naval.pages') as $key => $data) {
            Page::firstOrCreate(['key' => $key], $data);
        }
        OrganizationStructure::fill();
        SatuanNavigation::fill(config('satuan_navigation'));
    }
}
