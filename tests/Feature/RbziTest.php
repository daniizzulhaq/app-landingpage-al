<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Document;
use App\Models\Page;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbziTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_rbzi_profile_and_unit_pages_render_and_are_in_sitemap(): void
    {
        $urls = [route('site.rbzi.index'), route('site.rbzi.survey'), route('site.gallery.magazines')];
        foreach (array_keys(config('rbzi.areas')) as $slug) {
            $urls[] = route('site.rbzi.area', $slug);
        }
        foreach (array_keys(config('satuan')) as $slug) {
            $urls[] = route('site.related-units.show', $slug);
        }
        foreach (['visi-misi', 'tugas-fungsi', 'sejarah-singkat'] as $section) {
            $urls[] = route('site.profile.section', $section);
        }
        foreach (['penpas', 'ucapan'] as $jenis) {
            $urls[] = route('site.gallery.collection', $jenis);
        }
        $sitemap = $this->get('/sitemap.xml')->assertOk();
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
            $sitemap->assertSee($url, false);
        }
        $this->get('/zona-integritas')->assertRedirect('/bidang-rb/zi');
        $this->get('/bidang/tidak-ada')->assertNotFound();
        $this->get('/satuan/tidak-ada')->assertNotFound();
        $this->get('/galeri/tidak-ada')->assertNotFound();
        $this->get('/profil/visi-misi')->assertSee('<title>Visi &amp; Misi |', false);
    }

    public function test_rbzi_publications_respect_publication_status_date_and_area(): void
    {
        $base = ['type' => 'berita', 'isi' => '<p>Dokumentasi integritas</p>', 'rb_bidang' => 'manajemen-perubahan'];
        $visible = Post::create($base + ['judul' => 'Publikasi Integritas Tayang', 'status' => 'published', 'published_at' => now()->subDay()]);
        Post::create($base + ['judul' => 'Rahasia Draf Integritas', 'status' => 'draft']);
        Post::create($base + ['judul' => 'Rahasia Menunggu Integritas', 'status' => 'pending']);
        Post::create($base + ['judul' => 'Rahasia Jadwal Integritas', 'status' => 'published', 'published_at' => now()->addDay()]);
        foreach (['/bidang-rb/zi', '/bidang/manajemen-perubahan'] as $url) {
            $this->get($url)->assertOk()->assertSee($visible->judul)
                ->assertDontSee('Rahasia Draf')->assertDontSee('Rahasia Menunggu')->assertDontSee('Rahasia Jadwal');
        }
        $this->get('/bidang/penguatan-pengawasan')->assertDontSee($visible->judul);
    }

    public function test_gallery_types_and_documents_are_separated(): void
    {
        foreach (['penpas', 'ucapan'] as $jenis) {
            $album = Album::create(['judul' => 'Publikasi '.$jenis, 'jenis' => $jenis, 'status' => 'published', 'published_at' => now()->subDay()]);
            Photo::create(['album_id' => $album->id, 'path' => 'albums/test.webp']);
        }
        $draft = Album::create(['judul' => 'Penpas Belum Tayang', 'jenis' => 'penpas', 'status' => 'pending']);
        Photo::create(['album_id' => $draft->id, 'path' => 'albums/test.webp']);
        $this->get('/galeri/penpas')->assertSee('Publikasi penpas')->assertDontSee('Publikasi ucapan')->assertDontSee('Penpas Belum Tayang');
        $this->get('/galeri/ucapan')->assertSee('Publikasi ucapan')->assertDontSee('Publikasi penpas');
        Document::create(['judul' => 'Majalah Integritas Uji', 'kategori' => 'majalah', 'path' => 'test.pdf']);
        Document::create(['judul' => 'Dokumen Integritas Uji', 'kategori' => 'rb_zi', 'path' => 'test.pdf']);
        $this->get('/galeri/majalah')->assertSee('Majalah Integritas Uji')->assertDontSee('Dokumen Integritas Uji');
        $this->get('/bidang-rb/zi')->assertSee('Dokumen Integritas Uji')->assertDontSee('Majalah Integritas Uji');
    }

    public function test_operator_can_submit_rbzi_content_but_cannot_publish_it(): void
    {
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $data = ['judul' => 'Laporan Integritas Operator', 'isi' => '<p>Pelaksanaan perubahan</p>', 'rb_bidang' => 'penguatan-pengawasan', 'action' => 'submit'];
        $this->actingAs($operator)->post(route('admin.posts.store', 'berita'), $data)->assertRedirect();
        $this->assertDatabaseHas('posts', ['judul' => $data['judul'], 'rb_bidang' => $data['rb_bidang'], 'status' => 'pending', 'unit_id' => $operator->unit_id]);
        $this->get('/bidang/penguatan-pengawasan')->assertDontSee($data['judul']);
        $activity = Post::create(['type' => 'kegiatan', 'judul' => 'Kegiatan Integritas Operator', 'isi' => '<p>Kegiatan</p>', 'rb_bidang' => 'penguatan-pengawasan', 'status' => 'draft', 'unit_id' => $operator->unit_id, 'user_id' => $operator->id]);
        $this->get(route('admin.posts.index', ['type' => 'berita', 'rbzi' => 1]))->assertOk()
            ->assertSee($data['judul'])->assertSee($activity->judul)->assertSee(route('admin.posts.edit', ['kegiatan', $activity]), false);
        $data['rb_bidang'] = 'bidang-palsu';
        $this->post(route('admin.posts.store', 'berita'), $data)->assertSessionHasErrors('rb_bidang');
    }

    public function test_admin_can_create_ucapan_and_edit_rbzi_page(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.albums.store'), [
            'judul' => 'Ucapan Resmi Uji', 'jenis' => 'ucapan', 'action' => 'submit',
            'photos' => [UploadedFile::fake()->image('ucapan.jpg')],
        ])->assertRedirect();
        $this->assertDatabaseHas('albums', ['judul' => 'Ucapan Resmi Uji', 'jenis' => 'ucapan', 'status' => 'published']);
        $this->get('/galeri/ucapan')->assertSee('Ucapan Resmi Uji');
        $page = Page::byKey('rb_zi');
        $this->put(route('admin.pages.update', $page), ['judul' => 'RB/ZI', 'isi' => '<p>Komitmen Integritas Uji</p>'])->assertRedirect();
        $this->get('/bidang-rb/zi')->assertSee('Komitmen Integritas Uji');
        $this->get(route('admin.posts.create', ['type' => 'berita', 'rbzi' => 1]))->assertOk()->assertSee('value="penguatan-pengawasan"', false);
    }

    public function test_survey_uses_official_default_and_admin_configuration(): void
    {
        $this->get('/survey')->assertOk()->assertSee(config('rbzi.survey_url'), false);
        Setting::put('rbzi_survey_url', 'https://example.org/survei-satuan');
        Setting::put('rbzi_survey_title', 'Survei Pelayanan Satuan');
        $this->get('/survey')->assertOk()->assertSee('https://example.org/survei-satuan', false)->assertSee('Survei Pelayanan Satuan');
    }
}
