<?php

namespace Tests\Feature;

use App\Support\UploadLimits;
use Tests\TestCase;

class UploadLimitsTest extends TestCase
{
    public function test_oversized_posts_show_a_readable_page_even_with_debug_enabled(): void
    {
        config(['app.debug' => true]);
        $limit = UploadLimits::current()['postBytes'];
        if ($limit === 0) {
            $this->markTestSkipped('PHP has no post size limit.');
        }

        $this->call('POST', '/admin/konten/berita', [], [], [], ['CONTENT_LENGTH' => $limit + 1])
            ->assertStatus(413)->assertSee('Unggahan terlalu besar')->assertSee('Unggahan belum tersimpan')
            ->assertSee('Batas total satu kiriman')->assertSee('Kembali ke formulir')
            ->assertDontSee('PostTooLargeException')->assertDontSee('Exception trace')->assertDontSee('vendor/laravel');
    }

    public function test_json_clients_receive_a_413_message_and_the_active_limits(): void
    {
        $limits = UploadLimits::current();
        if ($limits['postBytes'] === 0) {
            $this->markTestSkipped('PHP has no post size limit.');
        }

        $this->call('POST', '/admin/konten/berita', [], [], [], [
            'CONTENT_LENGTH' => $limits['postBytes'] + 1,
            'HTTP_ACCEPT' => 'application/json',
        ])->assertStatus(413)->assertJsonPath('limits', $limits)
            ->assertJsonPath('message', 'Ukuran total kiriman melebihi batas unggahan hosting. Kurangi jumlah atau ukuran berkas, lalu kirim ulang.')
            ->assertJsonMissingPath('exception')->assertJsonMissingPath('trace');
    }

    public function test_a_post_below_the_size_limit_still_uses_normal_authentication(): void
    {
        $this->call('POST', '/admin/konten/berita', [], [], [], ['CONTENT_LENGTH' => 100])
            ->assertRedirect(route('admin.login'));
    }
}
