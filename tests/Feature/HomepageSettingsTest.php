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

    private function aboutPayload(array $extra = []): array
    {
        $payload = ['site_name' => 'PUSLATDIKSARMIL KODIKLATAL'];
        foreach (config('site.settings.Mengenal Lebih Dekat (Beranda)') as $key => $field) {
            if ($field['type'] !== 'image') {
                $payload[$key] = config('homepage.'.$key);
            }
        }

        return array_merge($payload, $extra);
    }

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
        $this->actingAs($operator)->put(route('admin.settings.update'), ['site_name' => 'Berubah', 'about_title' => 'Pengantar diubah operator'])->assertForbidden();
        $this->assertSame('PUSLATDIKSARMIL KODIKLATAL', Setting::where('key', 'site_name')->value('value'));
        $this->assertDatabaseMissing('settings', ['key' => 'about_title', 'value' => 'Pengantar diubah operator']);
    }

    public function test_invalid_photo_is_rejected_without_saving_the_text(): void
    {
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_name' => 'Invalid save', 'commander_photo' => UploadedFile::fake()->create('file.pdf', 20, 'application/pdf'),
        ])->assertSessionHasErrors('commander_photo');
        $this->assertSame('PUSLATDIKSARMIL KODIKLATAL', Setting::where('key', 'site_name')->value('value'));
    }

    public function test_super_admin_can_edit_the_entire_about_section_from_settings(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk()
            ->assertSee('Mengenal Lebih Dekat (Beranda)')->assertSee('name="about_image"', false)
            ->assertSee('name="about_title"', false)->assertSee('name="about_description"', false)
            ->assertSee('name="about_button_url"', false)->assertSee('Disiplin membentuk karakter.');

        $payload = $this->aboutPayload([
            'about_image' => UploadedFile::fake()->image('pengantar.jpg', 900, 600),
            'about_name' => 'NAMA KARTU BARU', 'about_full_name' => 'Nama Lengkap Satuan Uji',
            'about_motto' => 'Motto dari admin', 'about_eyebrow' => 'Tentang satuan kami',
            'about_title' => 'Judul pengantar yang baru', 'about_subtitle' => 'Baris kedua dari admin',
            'about_description' => "Paragraf pengantar dari admin.\n\nParagraf kedua. <script>alert('uji')</script>",
            'about_value_1' => 'Poin pertama baru', 'about_value_2' => 'Poin kedua baru', 'about_value_3' => 'Poin ketiga baru',
            'about_button_label' => 'Baca profil satuan', 'about_button_url' => 'https://example.com/profil-satuan',
        ]);
        $this->put(route('admin.settings.update'), $payload)->assertRedirect()->assertSessionHasNoErrors();
        $image = Setting::where('key', 'about_image')->value('value');
        Storage::disk('public')->assertExists($image);
        $this->get(route('home'))->assertOk()->assertSee($image)
            ->assertSee('NAMA KARTU BARU')->assertSee('Nama Lengkap Satuan Uji')->assertSee('Motto dari admin')
            ->assertSee('Tentang satuan kami')->assertSee('Judul pengantar yang baru')->assertSee('Baris kedua dari admin')
            ->assertSee('<p>Paragraf pengantar dari admin.</p>', false)->assertSee("Paragraf kedua. <script>alert('uji')</script>")
            ->assertDontSee("<script>alert('uji')</script>", false)
            ->assertSee('Poin pertama baru')->assertSee('Poin kedua baru')->assertSee('Poin ketiga baru')
            ->assertSee('href="https://example.com/profil-satuan"', false)->assertSee('Baca profil satuan');
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('value="Judul pengantar yang baru"', false)
            ->assertSee('name="hapus_about_image"', false)->assertSee('Nama Lengkap Satuan Uji');
        $this->assertStringNotContainsString($image, site_logo_url());
    }

    public function test_about_image_can_be_replaced_and_removed_and_empty_text_uses_defaults(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update'), $this->aboutPayload([
            'about_image' => UploadedFile::fake()->image('first.jpg'),
        ]))->assertSessionHasNoErrors();
        $first = Setting::where('key', 'about_image')->value('value');
        $this->put(route('admin.settings.update'), $this->aboutPayload([
            'about_image' => UploadedFile::fake()->image('replacement.png'),
        ]))->assertSessionHasNoErrors();
        $second = Setting::where('key', 'about_image')->value('value');
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
        $this->put(route('admin.settings.update'), $this->aboutPayload([
            'hapus_about_image' => '1', 'about_title' => '', 'about_button_url' => '',
        ]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($second);
        $this->get(route('home'))->assertOk()->assertDontSee($second)
            ->assertSee('Disiplin membentuk karakter.')->assertSee('href="'.route('site.about').'"', false);
        $this->assertNull(Setting::where('key', 'about_image')->value('value'));
    }

    public function test_about_settings_reject_unsafe_links_invalid_images_and_overlong_titles(): void
    {
        Storage::fake('public');
        Setting::put('about_title', 'Judul resmi yang tersimpan');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.settings.update'), $this->aboutPayload([
            'about_button_url' => 'javascript:alert(1)',
            'about_title' => str_repeat('a', 201),
            'about_image' => UploadedFile::fake()->create('invalid.pdf', 10, 'application/pdf'),
        ]))->assertSessionHasErrors(['about_button_url', 'about_title', 'about_image']);
        $this->assertSame('Judul resmi yang tersimpan', Setting::where('key', 'about_title')->value('value'));
        $this->assertSame([], Storage::disk('public')->allFiles('settings'));
    }
}
