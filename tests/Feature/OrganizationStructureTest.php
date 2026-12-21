<?php

namespace Tests\Feature;

use App\Models\Official;
use App\Models\User;
use App\Support\OrganizationStructure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationStructureTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_chart_follows_the_official_board(): void
    {
        $this->assertSame(14, Official::count());
        $this->get(route('site.structure'))->assertOk()->assertSeeInOrder([
            'Unsur Pimpinan', 'Yosafat Indarto', 'NRP 13267/P', 'Kartika W.S.',
            'Unsur Pembantu Pimpinan', 'Kadepopsdik', 'Kadepjian', 'Kadeppers', 'Kadeplog',
            'Unsur Pelayanan', 'Dansatma', 'Kaur Proga', 'Kaset', 'Kaakun',
            'Unsur Pelaksana', 'Dansepa', 'Danseba', 'Danseta', 'Dandemlat',
        ])->assertSee('img/pejabat/dandemlat.webp');
        $this->get(route('site.leaders'))->assertOk()->assertSee('Dandemlat')->assertSee('Kadepopsdik');
        foreach (Official::whereNotNull('foto')->pluck('foto') as $foto) {
            $this->assertFileExists(public_path($foto));
        }
    }

    public function test_refilling_keeps_admin_changes(): void
    {
        Official::where('jabatan', 'Dansepa')->update(['nama' => 'Pejabat Baru', 'jabatan' => 'Komandan Sekolah Perwira']);
        OrganizationStructure::fill();
        $this->assertSame(14, Official::count());
        $this->assertDatabaseHas('officials', ['nama' => 'Pejabat Baru', 'jabatan' => 'Komandan Sekolah Perwira']);
    }

    public function test_admin_must_choose_a_tier_for_officials(): void
    {
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $data = ['nama' => 'Budi', 'jabatan' => 'Kaur Baru', 'level' => 'pejabat', 'nrp' => '1/P'];
        $this->actingAs($admin)->post(route('admin.officials.store'), $data)->assertSessionHasErrors('unsur');
        $this->post(route('admin.officials.store'), [...$data, 'unsur' => 'pelayanan'])->assertSessionHasNoErrors();
        $this->get(route('site.structure'))->assertSee('Kaur Baru');
        $this->get(route('admin.officials.create'))->assertOk()->assertSee('Unsur pada bagan');
    }
}
