<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('featured_products', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug')->unique();
            $table->string('foto')->nullable();
            $table->string('caption', 500)->nullable();
            $table->longText('isi')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('featured_products');
    }
};
