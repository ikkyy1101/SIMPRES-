<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti tingkat Kecamatan menjadi Perguruan Tinggi.
     */
    public function up(): void
    {
        DB::table('prestasi')
            ->where('tingkat_prestasi', 'kecamatan')
            ->update(['tingkat_prestasi' => 'perguruan_tinggi']);
    }

    public function down(): void
    {
        DB::table('prestasi')
            ->where('tingkat_prestasi', 'perguruan_tinggi')
            ->update(['tingkat_prestasi' => 'kecamatan']);
    }
};
