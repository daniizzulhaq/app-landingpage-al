<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commander_histories', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('pangkat', 100)->nullable();
            $table->string('jabatan', 150);
            $table->unsignedSmallInteger('tahun_mulai')->index();
            $table->unsignedSmallInteger('tahun_selesai')->nullable();
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commander_histories');
    }
};
