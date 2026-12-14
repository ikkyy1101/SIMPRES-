<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Samakan tingkat kejuaraan lama dengan lima tingkat baru:
     * Internasional, Nasional, Provinsi, Kabupaten/Kota, Kecamatan.
     */
    public function up(): void
    {
        DB::table('prestasi')->where('tingkat_prestasi', 'lokal')->update(['tingkat_prestasi' => 'kabupaten_kota']);
        DB::table('prestasi')->where('tingkat_prestasi', 'daerah')->update(['tingkat_prestasi' => 'provinsi']);
    }

    public function down(): void
    {
        DB::table('prestasi')->where('tingkat_prestasi', 'kabupaten_kota')->update(['tingkat_prestasi' => 'lokal']);
        DB::table('prestasi')->where('tingkat_prestasi', 'provinsi')->update(['tingkat_prestasi' => 'daerah']);
        DB::table('prestasi')->where('tingkat_prestasi', 'kecamatan')->update(['tingkat_prestasi' => 'lokal']);
    }
};
