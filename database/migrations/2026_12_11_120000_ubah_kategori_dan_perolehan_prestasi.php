<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Samakan data lama dengan kategori baru (PPA/PPNA dirinci) dan
     * hapus pilihan perolehan "partisipasi".
     */
    public function up(): void
    {
        $mapJenis = [
            'non-akademik' => 'keagamaan',
            'seni_budaya' => 'seni',
            'teknologi_inovasi' => 'karya_tulis_ilmiah',
            'lainnya' => 'karya_tulis_ilmiah',
        ];

        foreach ($mapJenis as $lama => $baru) {
            DB::table('prestasi')->where('jenis_prestasi', $lama)->update(['jenis_prestasi' => $baru]);
        }

        DB::table('prestasi')->where('perolehan', 'partisipasi')->update(['perolehan' => 'finalis']);
    }

    public function down(): void
    {
        $mapJenis = [
            'keagamaan' => 'non-akademik',
            'seni' => 'seni_budaya',
            'karya_tulis_ilmiah' => 'teknologi_inovasi',
        ];

        foreach ($mapJenis as $baru => $lama) {
            DB::table('prestasi')->where('jenis_prestasi', $baru)->update(['jenis_prestasi' => $lama]);
        }
    }
};
