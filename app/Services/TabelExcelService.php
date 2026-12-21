<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Ekspor data sebagai berkas .xls berisi tabel HTML, sehingga Excel
 * langsung menampilkannya sebagai tabel tanpa dialog impor CSV.
 */
class TabelExcelService
{
    /**
     * @param  array<int,string>  $judulKolom
     * @param  iterable<int,array<int,string|int|null>>  $baris
     */
    public static function unduh(string $namaBerkas, array $judulKolom, iterable $baris): StreamedResponse
    {
        $namaFile = $namaBerkas.'_'.date('Ymd_His').'.xls';

        return response()->streamDownload(function () use ($judulKolom, $baris): void {
            echo "\xEF\xBB\xBF";
            echo '<html><head><meta charset="UTF-8"></head><body><table border="1">';

            echo '<thead><tr>';
            foreach ($judulKolom as $judul) {
                echo '<th>'.e($judul).'</th>';
            }
            echo '</tr></thead><tbody>';

            foreach ($baris as $kolom) {
                echo '<tr>';
                foreach ($kolom as $nilai) {
                    echo '<td>'.e((string) ($nilai ?? '')).'</td>';
                }
                echo '</tr>';
            }

            echo '</tbody></table></body></html>';
        }, $namaFile, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
