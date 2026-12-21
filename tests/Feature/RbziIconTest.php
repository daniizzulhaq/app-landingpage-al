<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbziIconTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_admin_can_upload_replace_resize_and_remove_an_area_icon(): void
    {
        Storage::fake('public');
        $page = Page::byKey('rb_manajemen_perubahan');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('name="icon_image"', false)->assertSee('name="icon_size"', false);
        $payload = ['judul' => $page->judul, 'isi' => '<p>Bidang perubahan</p>', 'icon_size' => 200];
        $this->put(route('admin.pages.update', $page), $payload + ['icon_image' => UploadedFile::fake()->image('ikon.png', 300, 300)])
            ->assertRedirect(route('admin.pages.index', ['rbzi' => 1]))->assertSessionHasNoErrors();
        $page->refresh();
        $first = $page->icon_image;
        $this->assertSame(200, $page->icon_size);
        Storage::disk('public')->assertExists([$first, ImageService::thumbPath($first)]);
        $this->get('/bidang-rb/zi')->assertOk()->assertSee($page->rbziIconUrl(), false)->assertSee('--rbzi-icon-size: 200px', false);

        $this->put(route('admin.pages.update', $page), $payload + ['icon_image' => UploadedFile::fake()->image('pengganti.jpg')])->assertSessionHasNoErrors();
        $page->refresh();
        Storage::disk('public')->assertMissing([$first, ImageService::thumbPath($first)]);
        $replacement = $page->icon_image;
        Storage::disk('public')->assertExists($replacement);

        $this->put(route('admin.pages.update', $page), $payload + ['hapus_icon_image' => 1])->assertSessionHasNoErrors();
        $this->assertNull($page->fresh()->icon_image);
        Storage::disk('public')->assertMissing([$replacement, ImageService::thumbPath($replacement)]);
        $this->get('/bidang-rb/zi')->assertSee(asset('img/zona-integritas.png'), false);
    }

    public function test_invalid_icon_and_size_are_rejected_and_other_pages_do_not_accept_icon_fields(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $page = Page::byKey('rb_penataan_tata_laksana');
        $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'judul' => $page->judul, 'icon_size' => 500,
            'icon_image' => UploadedFile::fake()->create('ikon.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['icon_size', 'icon_image']);
        $this->assertNull($page->fresh()->icon_image);
        $this->assertSame(150, $page->fresh()->icon_size);
        $other = Page::byKey('sejarah');
        $this->get(route('admin.pages.edit', $other))->assertOk()->assertDontSee('name="icon_image"', false);
        $this->put(route('admin.pages.update', $other), ['judul' => $other->judul, 'icon_size' => 180])->assertSessionHasErrors('icon_size');
    }

    public function test_icon_management_is_limited_to_super_admin_and_lists_six_areas(): void
    {
        $page = Page::byKey('rb_manajemen_perubahan');
        $this->get(route('admin.pages.edit', $page))->assertRedirect(route('admin.login'));
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->get(route('admin.pages.edit', $page))->assertForbidden();
        $this->put(route('admin.pages.update', $page), ['judul' => $page->judul, 'icon_size' => 180])->assertForbidden();
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.pages.index', ['rbzi' => 1]))->assertOk()
            ->assertViewHas('pages', fn ($pages) => $pages->count() === 6 && $pages->every(fn ($item) => $item->isRbziArea()));
    }
}
