<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('judul', 200);
            $table->string('slug')->unique();
            $table->string('kategori', 80)->index();
            $table->date('tanggal');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi');
            $table->json('photos')->nullable();
            $table->string('video_path')->nullable();
            $table->string('youtube_url', 500)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->text('catatan_revisi')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_reports');
    }
};
