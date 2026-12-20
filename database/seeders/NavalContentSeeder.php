<?php

namespace Database\Seeders;

use App\Models\Official;
use App\Models\Page;
use App\Models\Unit;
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
            Official::firstOrCreate(['unit_id' => $unit->id, 'level' => 'pejabat'], [
                'nama' => '(diisi admin)', 'jabatan' => $data['jabatan'], 'urutan' => 1,
            ]);
        }
        foreach (config('naval.pages') as $key => $data) {
            Page::firstOrCreate(['key' => $key], $data);
        }
        Official::firstOrCreate(['level' => 'komandan'], [
            'nama' => '(diisi admin)', 'jabatan' => 'Komandan Puslatdiksarmil', 'urutan' => 1,
        ]);
        Official::firstOrCreate(['level' => 'wadan'], [
            'nama' => '(diisi admin)', 'jabatan' => 'Wakil Komandan Puslatdiksarmil', 'urutan' => 2,
        ]);
    }
}
