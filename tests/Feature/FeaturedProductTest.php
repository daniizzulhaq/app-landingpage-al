<?php

namespace Tests\Feature;

use App\Models\FeaturedProduct;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FeaturedProductTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function payload(array $extra = []): array
    {
        return array_merge(['judul' => 'Produk Unggulan Uji', 'caption' => 'Dokumentasi kegiatan uji.', 'isi' => '<p>Rilis kegiatan unggulan yang dapat dibaca masyarakat.</p>', 'urutan' => 0, 'action' => 'publish'], $extra);
    }

    public function test_empty_products_page_has_the_photo_box_and_main_navigation(): void
    {
        $this->get(route('site.products.index'))->assertOk()->assertSee('PRODUK UNGGULAN')->assertSee('Dokumentasi kegiatan belum tersedia.')
            ->assertSee(route('site.products.index'), false);
        $this->get('/produk-unggulan/tidak-ada')->assertNotFound();
    }

    public function test_published_releases_show_the_title_photo_caption_and_full_body_in_order(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('featured-products/kegiatan.webp', 'fixture');
        $body = '<p>'.str_repeat('Uraian lengkap kegiatan satuan. ', 80).'</p><p>Kalimat penutup rilis lengkap.</p>';
        $product = FeaturedProduct::create(['judul' => 'Judul Rilis Foto Unggulan', 'foto' => 'featured-products/kegiatan.webp', 'caption' => 'Keterangan dokumentasi resmi.', 'isi' => $body, 'status' => 'published', 'published_at' => now()->subDay()]);
        $second = FeaturedProduct::create(['judul' => 'Urutan Paling Atas', 'foto' => 'featured-products/kegiatan.webp', 'isi' => '<p>Rilis paling atas.</p>', 'status' => 'published', 'urutan' => 0, 'published_at' => now()]);
        $this->get(route('site.products.index'))->assertOk()->assertSeeInOrder([$second->judul, $product->judul, media_url($product->foto), $product->caption, 'Kalimat penutup rilis lengkap.'], false);
        $this->get($product->url())->assertOk()->assertSee('<h1 class="featured-release-title">'.$product->judul.'</h1>', false)->assertSee('Kalimat penutup rilis lengkap.');
    }

    public function test_drafts_and_future_publications_are_hidden_from_public_search_and_sitemap(): void
    {
        $draft = FeaturedProduct::create(['judul' => 'ProdukRahasia Draf', 'isi' => '<p>ProdukRahasia</p>', 'status' => 'draft']);
        $future = FeaturedProduct::create(['judul' => 'ProdukRahasia Jadwal', 'isi' => '<p>ProdukRahasia</p>', 'status' => 'published', 'published_at' => now()->addDay()]);
        $visible = FeaturedProduct::create(['judul' => 'UnggulanPublik Tayang', 'isi' => '<p>Rilis publik</p>', 'foto' => 'photo.webp', 'status' => 'published', 'published_at' => now()->subDay()]);
        $this->get(route('site.products.index'))->assertDontSee('ProdukRahasia')->assertSee($visible->judul);
        $this->get($draft->url())->assertNotFound();
        $this->get($future->url())->assertNotFound();
        $this->get(route('site.search', ['q' => 'ProdukRahasia']))->assertDontSee($draft->judul)->assertDontSee($future->judul);
        $this->get(route('site.search', ['q' => 'UnggulanPublik']))->assertSee($visible->url(), false)
            ->assertViewHas('results', fn ($groups) => $groups->contains(fn ($group) => $group['label'] === 'Produk Unggulan' && $group['items']->contains(fn ($item) => $item['title'] === $visible->judul)));
        $this->get('/sitemap.xml')->assertSee($visible->url(), false)->assertDontSee($draft->url(), false)->assertDontSee($future->url(), false);
        $visible->update(['status' => 'draft']);
        $this->get('/sitemap.xml')->assertDontSee($visible->url(), false);
    }

    public function test_super_admin_can_create_edit_replace_photos_unpublish_and_delete(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.featured-products.create'))->assertOk()->assertSee('name="judul"', false)->assertSee('name="foto"', false)->assertSee('name="isi"', false);
        $this->post(route('admin.featured-products.store'), $this->payload(['foto' => UploadedFile::fake()->image('kegiatan.jpg', 1200, 800), 'isi' => '<p>Rilis aman <strong>tebal</strong>.</p><script>alert(1)</script>']))
            ->assertRedirect(route('admin.featured-products.index'))->assertSessionHasNoErrors();
        $product = FeaturedProduct::firstOrFail();
        $slug = $product->slug;
        $firstPhoto = $product->foto;
        Storage::disk('public')->assertExists([$firstPhoto, ImageService::thumbPath($firstPhoto)]);
        $this->assertStringNotContainsString('<script', $product->isi);
        $this->get(route('admin.featured-products.edit', $product))->assertOk();
        $this->put(route('admin.featured-products.update', $product), $this->payload(['judul' => 'Judul Baru Tetap Bertautan']))->assertSessionHasNoErrors();
        $this->assertSame($slug, $product->fresh()->slug);
        $this->assertSame($firstPhoto, $product->fresh()->foto);
        $this->put(route('admin.featured-products.update', $product), $this->payload(['foto' => UploadedFile::fake()->image('pengganti.png')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing([$firstPhoto, ImageService::thumbPath($firstPhoto)]);
        $replacement = $product->fresh()->foto;
        Storage::disk('public')->assertExists($replacement);
        $this->put(route('admin.featured-products.update', $product), $this->payload(['action' => 'draft']))->assertSessionHasNoErrors();
        $this->get($product->url())->assertNotFound();
        $this->delete(route('admin.featured-products.destroy', $product))->assertRedirect(route('admin.featured-products.index'));
        Storage::disk('public')->assertMissing([$replacement, ImageService::thumbPath($replacement)]);
        $this->assertDatabaseMissing('featured_products', ['id' => $product->id]);
    }

    public function test_publishing_requires_a_valid_photo_and_nonempty_release_but_drafts_can_be_incomplete(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload(['isi' => '<p><br></p>']))->assertSessionHasErrors(['foto', 'isi']);
        $this->post(route('admin.featured-products.store'), $this->payload(['foto' => UploadedFile::fake()->create('foto.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('foto');
        $this->assertDatabaseCount('featured_products', 0);
        $this->post(route('admin.featured-products.store'), ['judul' => 'Draf Belum Lengkap', 'action' => 'draft'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('featured_products', ['judul' => 'Draf Belum Lengkap', 'status' => 'draft', 'foto' => null]);
        $draft = FeaturedProduct::firstOrFail();
        $this->put(route('admin.featured-products.update', $draft), $this->payload(['foto' => UploadedFile::fake()->image('foto.jpg')]))->assertSessionHasNoErrors();
        $this->put(route('admin.featured-products.update', $draft), $this->payload(['hapus_foto' => 1]))->assertSessionHasErrors('foto');
        $this->assertNotNull($draft->fresh()->foto);
    }

    public function test_only_super_admin_can_manage_featured_products(): void
    {
        $product = FeaturedProduct::create(['judul' => 'Produk Milik Admin', 'status' => 'draft']);
        $this->get(route('admin.featured-products.index'))->assertRedirect(route('admin.login'));
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->get(route('admin.featured-products.index'))->assertForbidden();
        $this->get(route('admin.featured-products.create'))->assertForbidden();
        $this->get(route('admin.featured-products.edit', $product))->assertForbidden();
        $this->post(route('admin.featured-products.store'), $this->payload())->assertForbidden();
        $this->put(route('admin.featured-products.update', $product), $this->payload())->assertForbidden();
        $this->delete(route('admin.featured-products.destroy', $product))->assertForbidden();
        $this->assertDatabaseHas('featured_products', ['id' => $product->id]);
    }
}
