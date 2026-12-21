<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RbziMigrationRecoveryTest extends TestCase
{
    use DatabaseMigrations;

    private function migration(): object
    {
        return require database_path('migrations/2026_12_21_000001_add_rbzi_and_gallery_sections.php');
    }

    private function withoutNewConfiguration(): void
    {
        config(['rbzi' => null, 'satuan' => null]);
    }

    public function test_new_install_does_not_require_the_new_configuration_to_be_loaded(): void
    {
        $migration = $this->migration();
        $migration->down();
        $this->withoutNewConfiguration();
        $migration->up();

        $this->assertTrue(Schema::hasColumn('posts', 'rb_bidang'));
        $this->assertTrue(Schema::hasColumn('albums', 'jenis'));
        $this->assertDatabaseHas('pages', ['key' => 'rb_penataan_tata_laksana', 'judul' => 'Penataan Tata Laksana']);
        $this->assertDatabaseHas('pages', ['key' => 'satuan_satdik_4', 'judul' => 'Satdik 4']);
    }

    public function test_retry_after_both_columns_exist_preserves_edited_content_and_has_no_duplicates(): void
    {
        DB::table('pages')->where('key', 'rb_zi')->update(['isi' => '<p>Isi resmi dari admin.</p>']);
        DB::table('pages')->whereIn('key', ['rb_manajemen_perubahan', 'satuan_kodikopsla'])->delete();
        DB::table('albums')->insert(['judul' => 'Album lama tetap tersimpan', 'slug' => 'album-lama-tetap-tersimpan', 'jenis' => 'penpas', 'status' => 'published']);
        $this->withoutNewConfiguration();

        $migration = $this->migration();
        $migration->up();
        $count = DB::table('pages')->count();
        $migration->up();

        $this->assertSame($count, DB::table('pages')->count());
        $this->assertDatabaseHas('pages', ['key' => 'rb_zi', 'isi' => '<p>Isi resmi dari admin.</p>']);
        $this->assertDatabaseHas('pages', ['key' => 'rb_manajemen_perubahan']);
        $this->assertDatabaseHas('pages', ['key' => 'satuan_kodikopsla']);
        $this->assertDatabaseHas('albums', ['slug' => 'album-lama-tetap-tersimpan', 'jenis' => 'penpas', 'status' => 'published']);
    }

    public function test_retry_can_complete_a_partially_created_schema(): void
    {
        Schema::table('albums', fn (Blueprint $table) => $table->dropColumn('jenis'));
        $this->withoutNewConfiguration();
        $this->migration()->up();

        $this->assertTrue(Schema::hasColumn('posts', 'rb_bidang'));
        $this->assertTrue(Schema::hasColumn('albums', 'jenis'));
        $this->assertDatabaseHas('pages', ['key' => 'rb_zi']);
    }
}
