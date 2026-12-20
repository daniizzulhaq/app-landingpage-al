<?php

namespace Tests\Feature;

use App\Models\Official;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommanderProfileTest extends TestCase
{
    public function test_unconfigured_commander_uses_naval_defaults_without_inventing_a_name(): void
    {
        app()->instance('settings.memo', []);
        $original = new Official(['level' => 'komandan', 'nama' => '(diisi admin)', 'tugas' => 'Demo riwayat']);
        $display = $original->forDisplay();

        $this->assertSame('', $display->nama);
        $this->assertSame('Komandan Puslatdiksarmil', $display->jabatan);
        $this->assertNull($display->tugas);
        $this->assertSame('(diisi admin)', $original->nama);
    }

    public function test_configured_officials_are_preserved(): void
    {
        foreach (['komandan', 'wadan'] as $level) {
            $official = new Official(['level' => $level, 'nama' => 'Nama dari admin', 'pangkat' => 'Kolonel Laut (P)', 'tugas' => 'Profil resmi']);
            $this->assertSame($official->getAttributes(), $official->forDisplay()->getAttributes());
        }
    }

    public function test_commander_photo_works_without_storage_and_supports_admin_uploads(): void
    {
        Storage::fake('public');
        $official = new Official(['level' => 'komandan']);
        $this->assertSame(asset('img/komandan-puslatdiksarmil.webp'), $official->fotoUrl());
        $this->assertFileExists(public_path('img/komandan-puslatdiksarmil.webp'));
        Storage::disk('public')->put('officials/custom.webp', 'custom photo');
        $official->foto = 'officials/custom.webp';
        $this->assertSame(asset('storage/officials/custom.webp'), $official->fotoUrl());
    }

    public function test_welcome_uses_shared_admin_settings_and_escapes_markup(): void
    {
        app()->instance('settings.memo', ['welcome_title' => 'Pesan Komandan', 'welcome_text' => "Paragraf pertama.\n\n<script>alert(1)</script>"]);
        $page = Page::sambutanKomandanForDisplay();
        $this->assertSame('Pesan Komandan', $page->judul);
        $this->assertStringContainsString('<p>Paragraf pertama.</p>', $page->isi);
        $this->assertStringNotContainsString('<script>', $page->isi);
    }
}
