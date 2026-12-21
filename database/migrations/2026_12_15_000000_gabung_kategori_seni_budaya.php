<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Gabungkan kategori Seni dan Budaya menjadi satu kategori,
     * lalu tambahkan kategori Sains.
     */
    public function up(): void
    {
        DB::table('prestasi')->whereIn('jenis_prestasi', ['seni', 'budaya'])
            ->update(['jenis_prestasi' => 'seni_budaya']);
    }

    public function down(): void
    {
        DB::table('prestasi')->where('jenis_prestasi', 'seni_budaya')
            ->update(['jenis_prestasi' => 'seni']);
    }
};
