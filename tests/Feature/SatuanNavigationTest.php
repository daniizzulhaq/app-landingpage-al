<?php

namespace Tests\Feature;

use App\Models\Official;
use App\Models\Unit;
use App\Support\SatuanNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SatuanNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_all_twelve_submenus_open_their_own_unit_pages(): void
    {
        $home = $this->get(route('home'))->assertOk();
        $document = new \DOMDocument;
        @$document->loadHTML($home->getContent());
        $xpath = new \DOMXPath($document);
        $menu = '//ul[contains(concat(" ", normalize-space(@class), " "), " satuan-menu ")]';
        $this->assertCount(3, $xpath->query($menu.'/li'));
        $this->assertCount(0, $xpath->query($menu.'/li/a'));
        $this->assertSame([
            'Unsur pembantu pimpinan',
            'Unsur pelaksana pimpinan',
            'Unsur pelayanan pimpinan',
        ], array_map(fn ($node) => trim($node->textContent), iterator_to_array($xpath->query($menu.'/li/details/summary'))));
        $links = $xpath->query('//ul[contains(@class,"satuan-submenu-links")]//a');
        $this->assertCount(12, $links);
        $this->assertSame([
            'Departemen Operasional Pendidikan', 'Departemen Pengkajian', 'Departemen Personel', 'Departemen Logistik',
            'Sekolah Perwira', 'Sekolah Bintara', 'Sekolah Tamtama', 'Satuan Demontrasi dan Pelatihan',
            'Satuan Markas', 'Akuntasi', 'Urusan Program Anggaran', 'Sekretariatan',
        ], array_map(fn ($node) => trim($node->textContent), iterator_to_array($links)));

        $index = 0;
        foreach (config('satuan_navigation') as $group) {
            foreach ($group['children'] as [$label, $position, $slug]) {
                $url = route('site.units.show', $slug);
                $this->assertSame($url, $links[$index++]->getAttribute('href'));
                $this->assertStringNotContainsString('/profil/', $url);
                $unit = Unit::where('slug', $slug)->firstOrFail();
                $this->get($url)->assertOk()->assertViewIs('site.profile.unit')
                    ->assertViewHas('unit', fn ($pageUnit) => $pageUnit->id === $unit->id)
                    ->assertViewHas('navigationGroup', fn ($pageGroup) => $pageGroup['label'] === $group['label'])
                    ->assertSee('SATUAN PUSLATDIKSARMIL')
                    ->assertSee('aria-label="Navigasi satuan"', false)
                    ->assertDontSee('aria-label="Navigasi profil"', false)
                    ->assertSee($unit->name)->assertSee($unit->officials->first()->namaTampil());
            }
        }
    }

    public function test_filling_destinations_preserves_existing_content_and_assignments(): void
    {
        $unit = Unit::where('slug', 'departemen-pengkajian')->firstOrFail();
        $unit->update(['name' => 'Departemen Pengkajian Diperbarui', 'tugas_pokok' => '<p>Materi resmi admin.</p>']);
        $official = Official::where('jabatan', 'Kadepjian')->firstOrFail();
        $otherUnit = Unit::where('slug', 'departemen-personel')->firstOrFail();
        $official->update(['unit_id' => $otherUnit->id, 'nama' => 'Pejabat Pilihan Admin']);
        $count = Unit::count();

        SatuanNavigation::fill(config('satuan_navigation'));
        SatuanNavigation::fill(config('satuan_navigation'));

        $this->assertSame($count, Unit::count());
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => 'Departemen Pengkajian Diperbarui', 'tugas_pokok' => '<p>Materi resmi admin.</p>']);
        $this->assertDatabaseHas('officials', ['id' => $official->id, 'unit_id' => $otherUnit->id, 'nama' => 'Pejabat Pilihan Admin']);
        $this->get(route('site.units.show', $unit->slug))->assertOk()->assertSee('Materi resmi admin.')->assertDontSee('Pejabat Pilihan Admin');
        $this->get(route('site.units.show', $otherUnit->slug))->assertOk()->assertSee('Pejabat Pilihan Admin');
    }
}
