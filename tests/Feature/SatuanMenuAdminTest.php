<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Unit;
use App\Models\User;
use App\Support\SatuanNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SatuanMenuAdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
    }

    private function menuLinks(): array
    {
        $document = new \DOMDocument;
        @$document->loadHTML($this->get(route('home'))->assertOk()->getContent());
        $xpath = new \DOMXPath($document);

        return array_map(fn ($node) => trim($node->textContent), iterator_to_array(
            $xpath->query('//ul[contains(@class,"satuan-submenu-links")]//a')
        ));
    }

    public function test_only_super_admin_can_manage_the_menu(): void
    {
        $this->get(route('admin.satuan-menu.edit'))->assertRedirect(route('admin.login'));
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->get(route('admin.satuan-menu.edit'))->assertForbidden();
        $this->put(route('admin.satuan-menu.update'), SatuanNavigation::editable())->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.satuan-menu.edit'))->assertOk()
            ->assertSee('Tambah Kelompok')->assertSee('Simpan Menu')->assertSee('Ubah Isi Halaman');
    }

    public function test_admin_can_rename_reorder_hide_and_retarget_submenus(): void
    {
        $menu = SatuanNavigation::editable();
        // Warm both settings and rendered navigation before saving.
        $this->menuLinks();
        $menu['label'] = 'Organisasi';
        $menu['groups'] = [$menu['groups'][2], $menu['groups'][0]];
        $menu['groups'][0]['label'] = 'Dukungan';
        $children = $menu['groups'][0]['children'];
        $menu['groups'][0]['children'] = [$children[3], $children[0], $children[1]];
        $menu['groups'][0]['children'][0]['label'] = 'Sekretariat Baru';
        $destination = Unit::where('slug', 'departemen-pengkajian')->firstOrFail();
        $menu['groups'][0]['children'][0]['unit_id'] = $destination->id;
        $menu['groups'][0]['children'][1]['visible'] = false;

        $this->actingAs($this->admin())->put(route('admin.satuan-menu.update'), $menu)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.satuan-menu.edit'));
        $this->assertSame(['Sekretariat Baru', 'Akuntasi', 'Departemen Operasional Pendidikan', 'Departemen Pengkajian', 'Departemen Personel', 'Departemen Logistik'], $this->menuLinks());
        $this->get(route('site.units.show', $destination->slug))->assertOk()
            ->assertViewHas('navigationLabel', 'Organisasi')
            ->assertViewHas('navigationGroup', fn ($group) => $group['label'] === 'Dukungan')
            ->assertSee('Sekretariat Baru')->assertSee('Organisasi');
        $this->assertSame('Organisasi', SatuanNavigation::editable()['label']);
    }

    public function test_admin_can_add_groups_and_link_new_unit_pages(): void
    {
        $unit = Unit::create(['name' => 'Unit Baru Admin', 'type' => 'staf', 'tugas_pokok' => '<p>Tugas unit baru.</p>']);
        $menu = SatuanNavigation::editable();
        $menu['groups'][] = ['label' => 'Kelompok Baru', 'visible' => true, 'children' => [
            ['label' => 'Layanan Baru', 'unit_id' => $unit->id, 'visible' => true],
        ]];
        $this->actingAs($this->admin())->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $this->assertContains('Layanan Baru', $this->menuLinks());
        $this->get(route('site.units.show', $unit->slug))->assertOk()
            ->assertSee('Tugas unit baru.')->assertViewHas('navigationGroup', fn ($group) => $group['label'] === 'Kelompok Baru');
    }

    public function test_hidden_empty_and_deleted_destinations_do_not_leave_broken_menu_links(): void
    {
        $menu = SatuanNavigation::editable();
        $menu['groups'][0]['visible'] = false;
        $menu['groups'][1]['children'] = [];
        $this->actingAs($this->admin())->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $this->assertCount(4, $this->menuLinks());
        Unit::where('slug', 'akuntansi')->delete();
        $this->assertCount(3, $this->menuLinks());
        $this->get(route('home'))->assertDontSee('href="'.route('site.units.show', 'akuntansi').'"', false);

        $menu['visible'] = false;
        $menu['groups'] = [];
        $this->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $this->get(route('home'))->assertOk()->assertDontSee('class="dropdown-menu satuan-menu"', false);
        $this->assertDatabaseHas('units', ['slug' => 'sekolah-perwira']);
        $menu['visible'] = true;
        $this->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $this->assertSame([], SatuanNavigation::menu()['groups']);
    }

    public function test_invalid_destination_and_blank_labels_preserve_the_saved_menu(): void
    {
        $menu = SatuanNavigation::editable();
        $this->actingAs($this->admin())->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $saved = Setting::where('key', SatuanNavigation::SETTING_KEY)->value('value');
        $menu['groups'][0]['children'][0]['unit_id'] = 999999;
        $menu['groups'][0]['label'] = '';
        $this->put(route('admin.satuan-menu.update'), $menu)
            ->assertSessionHasErrors(['groups.0.children.0.unit_id', 'groups.0.label']);
        $this->assertSame($saved, Setting::where('key', SatuanNavigation::SETTING_KEY)->value('value'));
    }

    public function test_menu_labels_are_escaped_and_unit_slug_changes_follow_the_same_destination(): void
    {
        $menu = SatuanNavigation::editable();
        $menu['groups'][0]['label'] = '<script>kelompok</script>';
        $menu['groups'][0]['children'][0]['label'] = '<img src=x onerror=alert(1)>';
        $this->actingAs($this->admin())->put(route('admin.satuan-menu.update'), $menu)->assertSessionHasNoErrors();
        $unit = Unit::findOrFail($menu['groups'][0]['children'][0]['unit_id']);
        $unit->update(['slug' => 'alamat-unit-baru']);
        $this->get(route('home'))->assertOk()->assertDontSee('<script>kelompok</script>', false)
            ->assertSee('&lt;script&gt;kelompok&lt;/script&gt;', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('href="'.route('site.units.show', 'alamat-unit-baru').'"', false);
    }
}
