<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Prestasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $prestasiQuery = Prestasi::query()->where('id_mahasiswa', $user->id);

        $totalPrestasi = (clone $prestasiQuery)->count();
        $terverifikasi = (clone $prestasiQuery)->where('status_verifikasi', 'terverifikasi')->count();
        $dalamProses = (clone $prestasiQuery)->where('status_verifikasi', 'menunggu')->count();
        $perluPerbaikan = (clone $prestasiQuery)->where('status_verifikasi', 'perlu_perbaikan')->count();

        $riwayatPrestasi = (clone $prestasiQuery)
            ->latest()
            ->limit(5)
            ->get();

        $semuaPrestasi = (clone $prestasiQuery)->get();

        // Pembagian PPA (akademik) dan PPNA (non-akademik).
        $totalPPA = $semuaPrestasi->filter(fn (Prestasi $p) => $p->kelompok() === 'PPA')->count();
        $totalPPNA = $totalPrestasi - $totalPPA;

        // Bintang penghargaan: 10 poin = 1 bintang, hanya prestasi terverifikasi.
        $totalBintang = $semuaPrestasi
            ->where('status_verifikasi', 'terverifikasi')
            ->sum(fn (Prestasi $p) => $p->bintang());

        // Rekapitulasi prestasi: hanya jumlah Juara 1, Juara 2, dan Juara 3.
        $rekapPerolehan = [];
        foreach (['juara_1', 'juara_2', 'juara_3'] as $key) {
            $rekapPerolehan[Prestasi::PEROLEHAN[$key]] = $semuaPrestasi->where('perolehan', $key)->count();
        }

        // Diagram batang: jumlah prestasi per kategori.
        $prestasiPerKategori = [];
        foreach (Prestasi::JENIS as $key => $label) {
            $prestasiPerKategori[$label] = (clone $prestasiQuery)->where('jenis_prestasi', $key)->count();
        }

        // Tren perkembangan prestasi per tahun.
        $trenTahunan = (clone $prestasiQuery)
            ->selectRaw('tahun_perolehan, COUNT(*) as total')
            ->groupBy('tahun_perolehan')
            ->orderBy('tahun_perolehan')
            ->pluck('total', 'tahun_perolehan')
            ->toArray();

        // Pengumuman terbaru & notifikasi.
        $pengumuman = Notifikasi::query()
            ->where('id_user', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'user',
            'totalPrestasi',
            'terverifikasi',
            'dalamProses',
            'perluPerbaikan',
            'riwayatPrestasi',
            'prestasiPerKategori',
            'pengumuman',
            'totalPPA',
            'totalPPNA',
            'totalBintang',
            'rekapPerolehan',
            'trenTahunan'
        ));
    }
}
