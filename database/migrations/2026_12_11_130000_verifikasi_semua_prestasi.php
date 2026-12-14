<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Skor tetap per peringkat, sama dengan Prestasi::SKOR_PERINGKAT. */
    private array $skorPerPeringkat = [
        'juara_1' => 100,
        'juara_2' => 80,
        'juara_3' => 60,
        'harapan' => 40,
        'finalis' => 20,
        'lainnya' => 10,
    ];

    /**
     * Samakan status semua data prestasi menjadi terverifikasi dan isi
     * skor sesuai peringkat agar data contoh tampil jelas dan konsisten.
     */
    public function up(): void
    {
        $idAdmin = DB::table('admins')->orderBy('id')->value('id');

        DB::table('prestasi')
            ->where('status_verifikasi', '!=', 'terverifikasi')
            ->update(['status_verifikasi' => 'terverifikasi']);

        foreach ($this->skorPerPeringkat as $perolehan => $skor) {
            DB::table('prestasi')
                ->where('perolehan', $perolehan)
                ->update(['skor' => $skor]);
        }

        DB::table('prestasi')
            ->whereNull('id_admin')
            ->update(['id_admin' => $idAdmin]);

        DB::table('prestasi')
            ->whereNull('diverifikasi_pada')
            ->update(['diverifikasi_pada' => now()]);

        DB::table('prestasi')
            ->whereNotNull('catatan_revisi')
            ->update(['catatan_revisi' => null]);

        // Notifikasi lama yang masih meminta perbaikan dokumen ikut disesuaikan.
        DB::table('notifikasi')
            ->where('judul', 'Perbaikan Dokumen Diperlukan')
            ->update([
                'judul' => 'Prestasi Berhasil Diverifikasi',
                'pesan' => DB::raw("REPLACE(pesan, 'Catatan Admin: ', 'Pengajuan prestasi telah diverifikasi. ')"),
                'dibaca_pada' => null,
            ]);
    }

    public function down(): void
    {
        // Perubahan data tidak dikembalikan.
    }
};
