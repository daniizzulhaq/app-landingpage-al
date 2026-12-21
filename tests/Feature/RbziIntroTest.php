<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbziIntroTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function payload(array $extra = []): array
    {
        return array_merge(['rbzi_intro_eyebrow' => 'INTEGRITAS SATUAN', 'rbzi_intro_title' => "Judul baru\nPelayanan satuan", 'isi' => '<p>Pengantar yang diubah admin.</p>', 'rbzi_video_source' => 'url', 'rbzi_video_url' => 'https://example.org/intro.mp4'], $extra);
    }

    public function test_admin_can_change_all_intro_text_and_video_url(): void
    {
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.rbzi.edit'))->assertOk()->assertSee('name="rbzi_intro_title"', false)->assertSee('name="rbzi_video_file"', false);
        $this->put(route('admin.rbzi.update'), $this->payload(['isi' => '<p>Pengantar baru.</p><script>alert(1)</script>']))->assertRedirect(route('admin.rbzi.edit'))->assertSessionHasNoErrors();
        $this->assertStringNotContainsString('<script', Page::byKey('rb_zi')->isi);
        $this->get('/bidang-rb/zi')->assertOk()->assertSee('INTEGRITAS SATUAN')->assertSee('Judul baru')->assertSee('Pengantar baru.')
            ->assertSee('https://example.org/intro.mp4', false)->assertDontSee('Sumber: Kodiklatal');
    }

    public function test_uploaded_video_and_poster_can_be_replaced_and_deleted(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.rbzi.update'), $this->payload([
            'rbzi_video_source' => 'upload', 'rbzi_video_file' => UploadedFile::fake()->create('intro.mp4', 20, 'video/mp4'),
            'rbzi_poster_file' => UploadedFile::fake()->image('sampul.png'),
        ]))->assertSessionHasNoErrors();
        $firstVideo = setting('rbzi_video_file');
        $firstPoster = setting('rbzi_poster_file');
        Storage::disk('public')->assertExists([$firstVideo, $firstPoster]);
        $this->get('/bidang-rb/zi')->assertSee(media_url($firstVideo), false)->assertSee(media_url($firstPoster), false);
        $this->put(route('admin.rbzi.update'), $this->payload([
            'rbzi_video_source' => 'upload', 'rbzi_video_file' => UploadedFile::fake()->create('pengganti.webm', 20, 'video/webm'),
        ]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($firstVideo);
        $replacement = Setting::where('key', 'rbzi_video_file')->value('value');
        Storage::disk('public')->assertExists($replacement);
        $this->put(route('admin.rbzi.update'), $this->payload(['rbzi_video_source' => 'hidden', 'hapus_rbzi_video_file' => 1, 'hapus_rbzi_poster_file' => 1]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing([$replacement, $firstPoster, ImageService::thumbPath($firstPoster)]);
        $this->get('/bidang-rb/zi')->assertDontSee('<video ', false);
    }

    public function test_upload_source_requires_video_and_rejects_invalid_files_and_urls(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.rbzi.update'), $this->payload(['rbzi_video_source' => 'upload']))->assertSessionHasErrors('rbzi_video_file');
        $this->put(route('admin.rbzi.update'), $this->payload(['rbzi_video_url' => 'javascript:alert(1)', 'rbzi_video_file' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf')]))->assertSessionHasErrors(['rbzi_video_url', 'rbzi_video_file']);
    }

    public function test_only_super_admin_can_manage_intro(): void
    {
        $this->get(route('admin.rbzi.edit'))->assertRedirect(route('admin.login'));
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->get(route('admin.rbzi.edit'))->assertForbidden();
        $this->put(route('admin.rbzi.update'), $this->payload())->assertForbidden();
    }
}
