<?php

use App\Support\OrganizationStructure;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['unsur' => 30, 'nrp' => 30] as $column => $length) {
            if (! Schema::hasColumn('officials', $column)) {
                Schema::table('officials', fn (Blueprint $table) => $table->string($column, $length)->nullable());
            }
        }

        // Pada instalasi baru, unit sudah dibuat oleh migrasi konversi sebelumnya.
        if (DB::table('units')->exists() || DB::table('officials')->exists()) {
            OrganizationStructure::fill();
        }
    }

    public function down(): void
    {
        Schema::table('officials', fn (Blueprint $table) => $table->dropColumn(['unsur', 'nrp']));
    }
};
