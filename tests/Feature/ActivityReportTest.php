<?php

namespace Tests\Feature;

use App\Models\ActivityReport;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityReportTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function operator(): User
    {
        return User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'judul' => 'Latihan satuan untuk publik', 'kategori' => 'latihan',
            'tanggal' => '2026-12-15', 'deskripsi' => 'Pelaksanaan latihan dan evaluasi kegiatan satuan.',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'action' => 'submit',
        ], $extra);
    }

    private function report(array $extra = []): ActivityReport
    {
        $report = new ActivityReport($this->payload());
        $report->forceFill(array_merge([
            'unit_id' => $this->operator()->unit_id, 'user_id' => $this->operator()->id,
            'status' => 'pending', 'photos' => [],
        ], $extra))->save();

        return $report;
    }

    public function test_public_about_and_reporting_pages_use_the_new_identity(): void
    {
        $this->get(route('site.about'))->assertOk()->assertSee('Tentang Puslatdiksarmil Kodiklatal')->assertSee('logo-puslatdiksarmil.png')->assertSee('Puslatdiksarmil');
        $this->get(route('site.reports.index'))->assertOk()->assertSee('Pelaporan Kegiatan Satuan');
        $this->get('/zona-integritas')->assertRedirect('/pelaporan-kegiatan');
        $this->get(route('admin.reports.create'))->assertRedirect(route('admin.login'));
    }

    public function test_operator_submits_their_report_and_admin_approves_it_for_public_video_gallery(): void
    {
        $this->actingAs($this->operator())->post(route('admin.reports.store'), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $report = ActivityReport::firstOrFail();
        $this->assertSame('pending', $report->status);
        $this->assertSame($this->operator()->unit_id, $report->unit_id);
        $this->get(route('site.reports.show', $report->slug))->assertNotFound();
        $this->get(route('site.gallery.videos'))->assertDontSee($report->judul);
        $this->actingAs($this->admin())->get(route('admin.approval.index'))->assertOk()->assertSee($report->judul);
        $this->post(route('admin.reports.approve', $report))->assertRedirect();
        $this->assertSame('published', $report->fresh()->status);
        $this->get(route('site.reports.show', $report->slug))->assertOk()->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
        $this->get(route('site.gallery.videos'))->assertOk()->assertSee($report->judul);
        $this->get(route('site.gallery.photos'))->assertDontSee($report->judul);
    }

    public function test_operator_cannot_change_another_units_report_or_approve(): void
    {
        $report = $this->report(['unit_id' => Unit::where('id', '!=', $this->operator()->unit_id)->value('id')]);
        $this->actingAs($this->operator());
        $this->get(route('admin.reports.edit', $report))->assertForbidden();
        $this->put(route('admin.reports.update', $report), $this->payload())->assertForbidden();
        $this->delete(route('admin.reports.destroy', $report))->assertForbidden();
        $this->post(route('admin.reports.approve', $report))->assertForbidden();
        $this->get(route('admin.reports.index'))->assertOk()->assertDontSee($report->judul);
        $this->post(route('admin.reports.store'), $this->payload(['unit_id' => $report->unit_id]))->assertSessionHasErrors('unit_id');
    }

    public function test_draft_can_be_saved_without_media_but_submission_requires_documentation(): void
    {
        $this->actingAs($this->operator())->post(route('admin.reports.store'), $this->payload(['youtube_url' => null, 'action' => 'draft']))->assertRedirect()->assertSessionHasNoErrors();
        $report = ActivityReport::firstOrFail();
        $this->assertSame('draft', $report->status);
        $this->put(route('admin.reports.update', $report), $this->payload(['youtube_url' => null]))->assertSessionHasErrors('photos');
    }

    public function test_photos_are_uploaded_published_in_gallery_and_deleted_with_report(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())->post(route('admin.reports.store'), $this->payload([
            'youtube_url' => null, 'unit_id' => $this->operator()->unit_id,
            'photos' => [UploadedFile::fake()->image('latihan.jpg', 800, 600)],
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $report = ActivityReport::firstOrFail();
        $this->assertSame('published', $report->status);
        $this->assertCount(1, $report->photos);
        Storage::disk('public')->assertExists($report->photos[0]);
        $this->get(route('site.gallery.photos'))->assertOk()->assertSee($report->judul);
        $this->get(route('site.gallery.videos'))->assertDontSee($report->judul);
        $this->get(route('site.reports.show', $report->slug))->assertOk()->assertSee('Galeri foto kegiatan');
        $this->delete(route('admin.reports.destroy', $report))->assertRedirect();
        Storage::disk('public')->assertMissing($report->photos[0]);
        $this->get(route('site.reports.show', $report->slug))->assertNotFound();
    }

    public function test_rejected_report_can_be_revised_and_draft_unpublishes_from_all_public_pages(): void
    {
        $report = $this->report();
        $this->actingAs($this->admin())->post(route('admin.reports.reject', $report), ['catatan_revisi' => 'Lengkapi hasil latihan.'])->assertRedirect();
        $this->assertSame('rejected', $report->fresh()->status);
        $this->actingAs($this->operator())->get(route('admin.reports.edit', $report))->assertOk()->assertSee('Lengkapi hasil latihan.');
        $this->put(route('admin.reports.update', $report), $this->payload())->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('pending', $report->fresh()->status);
        $this->actingAs($this->admin())->post(route('admin.reports.approve', $report))->assertRedirect();
        $this->actingAs($this->operator())->put(route('admin.reports.update', $report), $this->payload(['action' => 'draft']))->assertRedirect();
        $this->get(route('site.reports.show', $report->slug))->assertNotFound();
        $this->get(route('site.reports.index'))->assertDontSee($report->judul);
        $this->get(route('site.gallery.videos'))->assertDontSee($report->judul);
    }

    public function test_public_filters_hide_unpublished_reports_and_respect_unit_category_and_media(): void
    {
        $shown = $this->report(['status' => 'published', 'published_at' => now(), 'photos' => ['reports/photos/test.webp']]);
        $draft = $this->report(['judul' => 'Laporan rahasia draf', 'status' => 'draft']);
        $future = $this->report(['judul' => 'Laporan jadwal mendatang', 'status' => 'published', 'published_at' => now()->addDay()]);
        $this->get(route('site.reports.index', ['unit_id' => $shown->unit_id, 'kategori' => 'latihan', 'media' => 'foto']))->assertOk()->assertSee($shown->judul)->assertDontSee($draft->judul)->assertDontSee($future->judul);
        $this->get(route('site.reports.index', ['kategori' => 'olahraga']))->assertOk()->assertDontSee($shown->judul);
        $this->get(route('home'))->assertOk()->assertSee($shown->judul)->assertDontSee($draft->judul)->assertDontSee($future->judul);
        $this->get(route('site.reports.show', $future->slug))->assertNotFound();
    }

    public function test_invalid_files_links_and_unowned_photo_removal_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs($this->operator())->post(route('admin.reports.store'), $this->payload([
            'video' => UploadedFile::fake()->create('payload.php', 1, 'application/x-php'),
            'photos' => [UploadedFile::fake()->create('image.php', 1, 'application/x-php')],
            'youtube_url' => 'https://example.com/video',
        ]))->assertSessionHasErrors(['video', 'photos.0', 'youtube_url']);
        $report = $this->report();
        $this->put(route('admin.reports.update', $report), $this->payload(['remove_photos' => ['reports/photos/another-unit.webp']]))->assertSessionHasErrors('remove_photos.0');
    }

    public function test_video_upload_is_stored_and_can_be_replaced_then_removed_in_a_draft(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin())->post(route('admin.reports.store'), $this->payload([
            'unit_id' => $this->operator()->unit_id, 'youtube_url' => null,
            'video' => UploadedFile::fake()->create('latihan.mp4', 100, 'video/mp4'),
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $report = ActivityReport::firstOrFail();
        $oldPath = $report->video_path;
        Storage::disk('public')->assertExists($oldPath);
        $this->get(route('site.gallery.videos'))->assertOk()->assertSee('storage/'.$oldPath, false);
        $this->put(route('admin.reports.update', $report), $this->payload([
            'unit_id' => $report->unit_id, 'youtube_url' => null,
            'video' => UploadedFile::fake()->create('latihan-baru.webm', 100, 'video/webm'),
        ]))->assertRedirect()->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($oldPath);
        $newPath = $report->fresh()->video_path;
        Storage::disk('public')->assertExists($newPath);
        $this->put(route('admin.reports.update', $report), $this->payload([
            'unit_id' => $report->unit_id, 'youtube_url' => null, 'remove_video' => '1',
        ]))->assertSessionHasErrors('photos');
        Storage::disk('public')->assertExists($newPath);
        $this->put(route('admin.reports.update', $report), $this->payload([
            'unit_id' => $report->unit_id, 'youtube_url' => null, 'remove_video' => '1', 'action' => 'draft',
        ]))->assertRedirect()->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($newPath);
        $this->assertNull($report->fresh()->video_path);
    }
}
