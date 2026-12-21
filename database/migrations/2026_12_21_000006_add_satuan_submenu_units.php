<?php

use App\Support\SatuanNavigation;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        SatuanNavigation::fill(require __DIR__.'/../../config/satuan_navigation.php');
    }

    public function down(): void
    {
        // Profil satuan dan pejabat tetap disimpan agar suntingan admin tidak hilang.
    }
};
