<?php

namespace Tests\Feature;

use App\Models\Official;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_naval_identity_and_uploaded_reference_photos_are_the_defaults(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('PUSLATDIKSARMIL KODIKLATAL')
            ->assertSee('PUSAT PELATIHAN DAN PENDIDIKAN DASAR MILITER KODIKLATAL')
            ->assertSee('gedung-puslatdiksarmil.webp')->assertSee('komandan-puslatdiksarmil.webp')
            ->assertSee('Sambutan Komandan')->assertDontSee('naval-flag')->assertDontSee('Portal Informasi')
            ->assertDontSee('Kapolres')->assertDontSee('SKCK')->assertDontSee('navy-martadinata.jpg');
        $this->get(route('site.structure'))->assertOk()->assertSee('Departemen Operasi Pendidikan')
            ->assertSee('Sekolah Perwira')->assertSee('Sekolah Bintara')->assertSee('Sekolah Tamtama')
            ->assertSee('Komandan Puslatdiksarmil')->assertDontSee('Polsek')->assertDontSee('Kapolres');
        $this->get(route('site.schools'))->assertOk()->assertSee('Sekolah Perwira');
    }

    public function test_super_admin_can_change_both_photos_and_the_welcome_across_pages(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'PUSLATDIKSARMIL KODIKLATAL',
            'hero_title' => 'Pendidikan yang membentuk karakter',
            'hero_description' => 'Deskripsi yang diubah admin.',
            'hero_image' => UploadedFile::fake()->image('gedung.jpg', 1000, 600),
            'commander_photo' => UploadedFile::fake()->image('komandan.png', 600, 900),
            'commander_name' => 'Nama Resmi dari Admin', 'commander_rank' => 'Kolonel Laut (P)',
            'commander_position' => 'Komandan Puslatdiksarmil',
            'welcome_title' => 'Pesan dari Komandan',
            'welcome_text' => "Sambutan baru dari admin.\n\nParagraf kedua.", 'require_approval' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $hero = Setting::where('key', 'hero_image')->value('value');
        $photo = Setting::where('key', 'commander_photo')->value('value');
        Storage::disk('public')->assertExists([$hero, $photo]);
        $this->assertSame($photo, Official::where('level', 'komandan')->value('foto'));
        foreach (['home', 'site.leaders'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Nama Resmi dari Admin')->assertSee($photo)
                ->assertSee('Pesan dari Komandan')->assertSee('Sambutan baru dari admin.');
        }
        $this->get(route('home'))->assertSee($hero)->assertSee('Pendidikan yang membentuk karakter');
        $this->get(route('site.structure'))->assertSee('Nama Resmi dari Admin')->assertSee($photo);

        $this->put(route('admin.settings.update'), [
            'site_name' => 'PUSLATDIKSARMIL KODIKLATAL', 'hapus_hero_image' => '1', 'hapus_commander_photo' => '1',
        ])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertSee('gedung-puslatdiksarmil.webp')->assertSee('komandan-puslatdiksarmil.webp');
        Storage::disk('public')->assertMissing([$hero, $photo]);
    }

    public function test_unit_operator_cannot_change_site_identity(): void
    {
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->put(route('admin.settings.update'), ['site_name' => 'Berubah'])->assertForbidden();
        $this->assertSame('PUSLATDIKSARMIL KODIKLATAL', Setting::where('key', 'site_name')->value('value'));
    }

    public function test_invalid_photo_is_rejected_without_saving_the_text(): void
    {
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'Invalid save', 'commander_photo' => UploadedFile::fake()->create('file.pdf', 20, 'application/pdf'),
        ])->assertSessionHasErrors('commander_photo');
        $this->assertSame('PUSLATDIKSARMIL KODIKLATAL', Setting::where('key', 'site_name')->value('value'));
    }
}
