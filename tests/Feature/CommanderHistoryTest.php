<?php

namespace Tests\Feature;

use App\Models\CommanderHistory;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommanderHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function payload(array $extra = []): array
    {
        return array_merge(['nama' => 'Komandan Uji Riwayat', 'pangkat' => 'Kolonel Laut', 'jabatan' => 'Komandan Puslatdiksarmil', 'tahun_mulai' => 2020, 'tahun_selesai' => 2023, 'is_active' => 1], $extra);
    }

    public function test_admin_can_create_edit_hide_and_delete_a_history_with_photo(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.commander-histories.create'))->assertOk();
        $this->post(route('admin.commander-histories.store'), $this->payload(['foto' => UploadedFile::fake()->image('komandan.jpg')]))->assertRedirect(route('admin.commander-histories.index'))->assertSessionHasNoErrors();
        $history = CommanderHistory::firstOrFail();
        $path = $history->foto;
        Storage::disk('public')->assertExists($path);
        $this->get(route('site.commanders'))->assertOk()->assertSee($history->nama)->assertSee('2020 – 2023');
        $this->get(route('admin.commander-histories.edit', $history))->assertOk();
        $this->put(route('admin.commander-histories.update', $history), $this->payload(['nama' => 'Komandan Uji Diperbarui', 'is_active' => 0]))->assertSessionHasNoErrors();
        $this->get(route('site.commanders'))->assertDontSee('Komandan Uji Diperbarui');
        $this->delete(route('admin.commander-histories.destroy', $history))->assertRedirect();
        Storage::disk('public')->assertMissing([$path, ImageService::thumbPath($path)]);
        $this->assertDatabaseMissing('commander_histories', ['id' => $history->id]);
    }

    public function test_public_history_is_ordered_by_year_and_hides_inactive_records(): void
    {
        CommanderHistory::create($this->payload(['nama' => 'Komandan Arsip Lama', 'tahun_mulai' => 2015, 'tahun_selesai' => 2018]));
        CommanderHistory::create($this->payload(['nama' => 'Komandan Masih Menjabat', 'tahun_mulai' => 2024, 'tahun_selesai' => null]));
        CommanderHistory::create($this->payload(['nama' => 'Komandan Disembunyikan', 'is_active' => 0]));
        $this->get(route('site.commanders'))->assertOk()->assertSeeInOrder(['Komandan Masih Menjabat', 'Komandan Arsip Lama'])->assertSee('2024 – Sekarang')->assertDontSee('Komandan Disembunyikan');
        $this->get('/sitemap.xml')->assertSee(route('site.commanders'), false);
    }

    public function test_invalid_period_is_rejected_and_management_is_super_admin_only(): void
    {
        $this->get(route('admin.commander-histories.index'))->assertRedirect(route('admin.login'));
        $operator = User::where('email', 'operator@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($operator)->get(route('admin.commander-histories.index'))->assertForbidden();
        $this->post(route('admin.commander-histories.store'), $this->payload())->assertForbidden();
        $admin = User::where('email', 'admin@puslatdiksarmil.test')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.commander-histories.store'), $this->payload(['tahun_mulai' => 2023, 'tahun_selesai' => 2020]))->assertSessionHasErrors('tahun_selesai');
        $this->assertDatabaseCount('commander_histories', 0);
    }
}
