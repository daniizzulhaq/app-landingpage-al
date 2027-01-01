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
        $this->get(route('site.products.index'))->assertOk()->assertSee('Produk Unggulan')->assertSee('Dokumentasi kegiatan belum tersedia.')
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
        $this->actingAs($admin)->get(route('admin.featured-products.create'))->assertOk()->assertSee('name="judul"', false)->assertSee('name="foto"', false)->assertSee('Kegiatan yang Dilaksanakan')->assertSee('Tambah Kegiatan')->assertSee('Judul kegiatan')->assertSee('Keterangan kegiatan / rilis berita')->assertDontSee('Judul foto / produk unggulan')->assertSee('name="isi"', false);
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

    public function test_multiple_photos_can_be_uploaded_appended_removed_individually_and_deleted(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'fotos' => [UploadedFile::fake()->image('satu.jpg'), UploadedFile::fake()->image('dua.png'), UploadedFile::fake()->image('tiga.webp')],
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.featured-products.index'));
        $product = FeaturedProduct::firstOrFail();
        $original = $product->photoPaths();
        $this->assertCount(3, $original);
        $this->assertSame($original[0], $product->foto);
        $this->assertCount(2, $product->fotos);
        foreach ($original as $photo) {
            Storage::disk('public')->assertExists([$photo, ImageService::thumbPath($photo)]);
        }
        foreach ([route('site.products.index'), $product->url()] as $url) {
            $response = $this->get($url)->assertOk()->assertSee('2 foto kegiatan');
            foreach ($original as $photo) {
                $response->assertSee('href="'.media_url($photo).'" data-lightbox="produk-'.$product->id.'"', false);
            }
        }
        $this->get(route('admin.featured-products.edit', $product))->assertOk()->assertSee('Hapus foto kegiatan ini saat disimpan');
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'fotos' => [UploadedFile::fake()->image('empat.jpg')],
        ]))->assertSessionHasNoErrors();
        $appended = $product->fresh()->photoPaths();
        $this->assertCount(4, $appended);
        $this->assertSame($original, array_slice($appended, 0, 3));
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'hapus_fotos' => [$original[0], $original[2]],
        ]))->assertSessionHasNoErrors();
        $remaining = $product->fresh()->photoPaths();
        $this->assertSame([$original[1], $appended[3]], $remaining);
        $this->assertSame($original[1], $product->fresh()->foto);
        foreach ([$original[0], $original[2]] as $photo) {
            Storage::disk('public')->assertMissing([$photo, ImageService::thumbPath($photo)]);
        }
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'hapus_fotos' => $remaining,
        ]))->assertSessionHasErrors('foto');
        $this->assertSame($remaining, $product->fresh()->photoPaths());
        foreach ($remaining as $photo) {
            Storage::disk('public')->assertExists($photo);
        }
        $this->delete(route('admin.featured-products.destroy', $product))->assertRedirect(route('admin.featured-products.index'));
        foreach ($remaining as $photo) {
            Storage::disk('public')->assertMissing([$photo, ImageService::thumbPath($photo)]);
        }
    }

    public function test_legacy_photo_is_preserved_when_adding_gallery_and_all_photos_can_be_replaced(): void
    {
        Storage::fake('public');
        $old = 'featured-products/legacy.webp';
        Storage::disk('public')->put($old, 'fixture');
        $product = FeaturedProduct::create(['judul' => 'Produk Lama', 'foto' => $old, 'status' => 'draft']);
        $this->assertSame([$old], $product->photoPaths());
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.featured-products.update', $product), $this->payload([
            'fotos' => [UploadedFile::fake()->image('tambahan.jpg')],
        ]))->assertSessionHasNoErrors();
        $photos = $product->fresh()->photoPaths();
        $this->assertCount(2, $photos);
        $this->assertSame($old, $photos[0]);
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'hapus_fotos' => $photos,
            'fotos' => [UploadedFile::fake()->image('baru.jpg')],
        ]))->assertSessionHasNoErrors();
        $this->assertCount(1, $product->fresh()->photoPaths());
        foreach ($photos as $photo) {
            Storage::disk('public')->assertMissing($photo);
        }
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'action' => 'draft', 'hapus_fotos' => $product->fresh()->photoPaths(),
        ]))->assertSessionHasNoErrors();
        $this->assertSame([], $product->fresh()->photoPaths());
        $this->assertNull($product->fresh()->foto);
    }

    public function test_gallery_rejects_invalid_or_oversized_files_and_foreign_photo_deletions(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'fotos' => [UploadedFile::fake()->image('valid.jpg'), UploadedFile::fake()->create('document.pdf', 10, 'application/pdf')],
        ]))->assertSessionHasErrors('fotos.1');
        $this->get(route('admin.featured-products.create'))->assertOk()->assertSee('Periksa kembali isian Anda');
        $this->post(route('admin.featured-products.store'), $this->payload([
            'fotos' => [UploadedFile::fake()->image('large.jpg')->size(5121)],
        ]))->assertSessionHasErrors('fotos.0');
        $this->assertDatabaseCount('featured_products', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('featured-products'));
        $product = FeaturedProduct::create(['judul' => 'Produk Sendiri', 'foto' => 'featured-products/own.webp', 'status' => 'draft']);
        $foreign = 'featured-products/foreign.webp';
        Storage::disk('public')->put($foreign, 'fixture');
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'hapus_fotos' => [$foreign],
        ]))->assertSessionHasErrors('hapus_fotos.0');
        Storage::disk('public')->assertExists($foreign);
        $this->assertSame('draft', $product->fresh()->status);
    }

    public function test_cover_and_each_activity_photo_keep_their_own_captions_when_created_and_edited(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'foto' => UploadedFile::fake()->image('sampul.jpg'),
            'caption' => 'Keterangan khusus sampul.',
            'kegiatan' => [
                'new_0' => ['foto' => UploadedFile::fake()->image('kegiatan-satu.jpg'), 'judul' => 'Latihan Baris Berbaris', 'caption' => 'Pelaksanaan latihan baris berbaris.'],
                'new_2' => ['foto' => UploadedFile::fake()->image('kegiatan-dua.png'), 'judul' => 'Praktik Lapangan', 'caption' => "Praktik lapangan.\nPembinaan kedisiplinan."],
            ],
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.featured-products.index'));
        $product = FeaturedProduct::firstOrFail();
        $cover = $product->foto;
        [$first, $second] = $product->fotos;
        $this->assertSame([
            ['path' => $first, 'judul' => 'Latihan Baris Berbaris', 'caption' => 'Pelaksanaan latihan baris berbaris.'],
            ['path' => $second, 'judul' => 'Praktik Lapangan', 'caption' => "Praktik lapangan.\nPembinaan kedisiplinan."],
        ], $product->activityPhotos());
        foreach ([route('site.products.index'), $product->url()] as $url) {
            $this->get($url)->assertOk()->assertSeeInOrder([
                media_url($cover), '<figcaption>Keterangan khusus sampul.</figcaption>',
                'class="featured-activity-heading">Latihan Baris Berbaris', media_url($first), '<figcaption>Pelaksanaan latihan baris berbaris.</figcaption>',
                'class="featured-activity-heading">Praktik Lapangan', media_url($second), "<figcaption>Praktik lapangan.\nPembinaan kedisiplinan.</figcaption>",
            ], false);
        }
        $this->get(route('admin.featured-products.edit', $product))->assertOk()
            ->assertSee('name="kegiatan[0][judul]"', false)->assertSee('value="Latihan Baris Berbaris"', false)
            ->assertSee('name="kegiatan[0][caption]"', false)->assertSee('Pelaksanaan latihan baris berbaris.');
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'kegiatan' => [
                ['path' => $first, 'judul' => 'Latihan PBB Diperbarui', 'caption' => 'Keterangan foto pertama diperbarui.'],
                ['path' => $second, 'caption' => 'Keterangan foto kedua tetap terpisah.'],
                'new_0' => ['foto' => UploadedFile::fake()->image('kegiatan-tiga.jpg'), 'caption' => 'Dokumentasi foto ketiga.'],
            ],
        ]))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertSame($cover, $product->foto);
        $this->assertCount(3, $product->fotos);
        $third = $product->fotos[2];
        $this->assertSame('Keterangan foto pertama diperbarui.', $product->foto_captions[$first]);
        $this->assertSame('Latihan PBB Diperbarui', $product->foto_titles[$first]);
        $this->assertSame('Praktik Lapangan', $product->foto_titles[$second]);
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'foto' => UploadedFile::fake()->image('sampul-baru.jpg'),
            'hapus_fotos' => [$first],
            'kegiatan' => [
                ['path' => $first, 'caption' => 'Foto ini dihapus.'],
                ['path' => $second, 'foto' => UploadedFile::fake()->image('pengganti-kedua.jpg'), 'judul' => '<script>judul biasa</script>', 'caption' => '<script>teks biasa</script>'],
                ['path' => $third, 'caption' => 'Dokumentasi foto ketiga.'],
            ],
        ]))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertNotSame($cover, $product->foto);
        $this->assertCount(2, $product->fotos);
        $this->assertEquals([
            $product->fotos[0] => '<script>teks biasa</script>',
            $third => 'Dokumentasi foto ketiga.',
        ], $product->foto_captions);
        $this->assertSame('<script>judul biasa</script>', $product->foto_titles[$product->fotos[0]]);
        $this->assertArrayNotHasKey($first, $product->foto_titles);
        $this->assertArrayNotHasKey($second, $product->foto_titles);
        foreach ([$cover, $first, $second] as $removed) {
            Storage::disk('public')->assertMissing([$removed, ImageService::thumbPath($removed)]);
        }
        $this->get($product->url())->assertOk()->assertSee('&lt;script&gt;teks biasa&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;judul biasa&lt;/script&gt;', false)
            ->assertDontSee('<script>teks biasa</script>', false)->assertDontSee('<script>judul biasa</script>', false);
    }

    public function test_activity_rows_validate_their_own_file_caption_and_saved_photo(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'foto' => UploadedFile::fake()->image('sampul.jpg'),
            'kegiatan' => [
                ['caption' => 'Keterangan tanpa foto.'],
                ['foto' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'), 'caption' => 'Berkas salah.'],
                ['foto' => UploadedFile::fake()->image('valid.jpg'), 'judul' => str_repeat('x', 201), 'caption' => str_repeat('x', 200001)],
                ['path' => 'featured-products/foreign.webp', 'caption' => 'Foto milik produk lain.'],
            ],
        ]))->assertSessionHasErrors(['kegiatan.0.foto', 'kegiatan.1.foto', 'kegiatan.2.judul', 'kegiatan.2.caption', 'kegiatan.3.path']);
        $this->get(route('admin.featured-products.create'))->assertOk()->assertSee('Keterangan tanpa foto.')
            ->assertSee('name="kegiatan[0][foto]"', false)->assertSee('is-invalid');
        $this->assertDatabaseCount('featured_products', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('featured-products'));
    }

    public function test_draft_activity_photos_do_not_become_the_cover_and_publishing_requires_a_cover(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'action' => 'draft',
            'kegiatan' => [['foto' => UploadedFile::fake()->image('latihan.jpg'), 'caption' => 'Foto kegiatan tanpa sampul.']],
        ]))->assertSessionHasNoErrors();
        $product = FeaturedProduct::firstOrFail();
        $this->assertNull($product->foto);
        $this->assertCount(1, $product->fotos);
        $activityPath = $product->fotos[0];
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'action' => 'draft',
            'kegiatan' => [['path' => $activityPath, 'caption' => 'Keterangan kegiatan diperbarui.']],
        ]))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertNull($product->foto);
        $this->assertSame([$activityPath], $product->fotos);
        $this->put(route('admin.featured-products.update', $product), $this->payload())->assertSessionHasErrors('foto');
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'foto' => UploadedFile::fake()->image('sampul.jpg'),
        ]))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertNotSame($activityPath, $product->foto);
        $this->assertSame([$activityPath], $product->fotos);
        $this->assertSame('Keterangan kegiatan diperbarui.', $product->foto_captions[$activityPath]);
    }

    public function test_each_activity_can_have_a_long_release_without_a_shared_release(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $release = str_repeat("Uraian lengkap kegiatan latihan.\n", 50).'Penutup rilis kegiatan pertama.';
        $this->actingAs($admin)->post(route('admin.featured-products.store'), $this->payload([
            'foto' => UploadedFile::fake()->image('cover.jpg'),
            'isi' => '',
            'kegiatan' => [
                ['foto' => UploadedFile::fake()->image('first.jpg'), 'judul' => 'Kegiatan Pertama', 'caption' => $release],
                ['foto' => UploadedFile::fake()->image('second.jpg'), 'judul' => 'Kegiatan Kedua', 'caption' => 'Rilis terpisah kegiatan kedua.'],
            ],
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.featured-products.index'));
        $product = FeaturedProduct::firstOrFail();
        [$first, $second] = $product->fotos;
        $this->assertSame($release, $product->foto_captions[$first]);
        $this->assertStringContainsString('Kegiatan Pertama', $product->excerpt());
        $this->get(route('site.search', ['q' => 'Kegiatan Kedua']))->assertOk()->assertSee($product->url(), false);
        $this->get(route('site.search', ['q' => 'Penutup rilis kegiatan pertama']))->assertOk()->assertSee($product->url(), false);
        foreach ([route('site.products.index'), $product->url()] as $url) {
            $this->get($url)->assertOk()->assertSeeInOrder([
                $product->judul, 'Kegiatan yang Dilaksanakan', 'class="featured-activity-heading">Kegiatan Pertama',
                media_url($first), 'Penutup rilis kegiatan pertama.',
                'class="featured-activity-heading">Kegiatan Kedua', media_url($second), 'Rilis terpisah kegiatan kedua.',
            ], false);
        }
        $this->put(route('admin.featured-products.update', $product), $this->payload(['isi' => '']))->assertSessionHasNoErrors();
        $this->assertSame('Kegiatan Pertama', $product->fresh()->foto_titles[$first]);
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'isi' => '',
            'kegiatan' => [['path' => $first, 'caption' => ' '], ['path' => $second, 'caption' => "\n"]],
        ]))->assertSessionHasErrors('isi');
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'isi' => '', 'hapus_fotos' => [$first, $second],
        ]))->assertSessionHasErrors('isi');
        $this->assertSame($release, $product->fresh()->foto_captions[$first]);
        $this->put(route('admin.featured-products.update', $product), $this->payload([
            'isi' => '', 'kegiatan' => [['path' => $first, 'judul' => '', 'caption' => $release]],
        ]))->assertSessionHasNoErrors();
        $this->assertSame('', $product->fresh()->foto_titles[$first]);
    }
}
