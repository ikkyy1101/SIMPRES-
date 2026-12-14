<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Notifikasi;
use App\Models\Pimpinan;
use App\Models\Prestasi;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Aura Maylia - Lap. hal. 116-118)
        $admin = User::updateOrCreate(
            ['username' => 'admin01'],
            [
                'nama' => 'Aura Maylia',
                'nim' => null,
                'email' => 'aura12@gmail.com',
                'password' => 'Admin12345',
                'role' => 'admin',
                'no_hp' => '0812678898506',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'gender' => 'Perempuan',
            ]
        );

        $adminData = Admin::updateOrCreate(
            ['id_user' => $admin->id],
            [
                'nama' => $admin->nama,
                'username' => $admin->username,
                'email' => $admin->email,
                'no_hp' => $admin->no_hp,
            ]
        );

        // 2. Akun Pimpinan (Selvia Purnama Sari - Lap. hal. 128-132)
        $pimpinan = User::updateOrCreate(
            ['username' => 'pimpinan01'],
            [
                'nama' => 'Selvia Purnama Sari',
                'nim' => null,
                'email' => 'selvia@uinib.ac.id',
                'password' => 'Pimpinan12345',
                'role' => 'pimpinan',
                'no_hp' => '081234567890',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'gender' => 'Perempuan',
            ]
        );

        Pimpinan::updateOrCreate(
            ['id_user' => $pimpinan->id],
            [
                'nama' => $pimpinan->nama,
                'username' => $pimpinan->username,
                'email' => $pimpinan->email,
                'no_hp' => $pimpinan->no_hp,
                'jabatan' => 'Dekan Fakultas Sains dan Teknologi',
                'gender' => 'Perempuan',
            ]
        );

        // 3. Akun Mahasiswa Utama (Alya putri - Lap. hal. 104-106)
        $mhsAlya = User::updateOrCreate(
            ['username' => 'mahasiswa01'],
            [
                'nama' => 'Alya putri',
                'nim' => '2417020001',
                'email' => 'Alya01@gmail.com',
                'password' => 'Mhs12345',
                'role' => 'mahasiswa',
                'prodi' => 'Sistem Informasi',
                'fakultas' => 'Sains Dan Teknologi',
                'angkatan' => 2024,
                'gender' => 'Perempuan',
                'no_hp' => '082170001122',
            ]
        );

        // 4. Mahasiswa lainnya (dari tim & prodi saintek)
        $daftarMhs = [
            ['nama' => 'Dzikri Pratama Putra Ameri', 'nim' => '2317020149', 'username' => 'dzikri', 'prodi' => 'Sistem Informasi', 'angkatan' => 2023, 'gender' => 'Laki-laki', 'email' => 'dzikri@simpres.test'],
            ['nama' => 'Najwa Khairany Depi', 'nim' => '2417020020', 'username' => 'najwa', 'prodi' => 'Sistem Informasi', 'angkatan' => 2024, 'gender' => 'Perempuan', 'email' => 'najwa@simpres.test'],
            ['nama' => 'Muhamad Rizky', 'nim' => '2417020002', 'username' => 'rizky', 'prodi' => 'Sistem Informasi', 'angkatan' => 2024, 'gender' => 'Laki-laki', 'email' => 'rizky@simpres.test'],
            ['nama' => 'Ranny Fadila', 'nim' => '2417020019', 'username' => 'ranny', 'prodi' => 'Sistem Informasi', 'angkatan' => 2024, 'gender' => 'Perempuan', 'email' => 'ranny@simpres.test'],
            ['nama' => 'Nur Janna', 'nim' => '2417020015', 'username' => 'nurjanna', 'prodi' => 'Sistem Informasi', 'angkatan' => 2024, 'gender' => 'Perempuan', 'email' => 'nurjanna@simpres.test'],
            ['nama' => 'Budi Santoso', 'nim' => '2317020088', 'username' => 'budi', 'prodi' => 'Matematika', 'angkatan' => 2023, 'gender' => 'Laki-laki', 'email' => 'budi@simpres.test'],
            ['nama' => 'Siti Nurhaliza', 'nim' => '2417020099', 'username' => 'siti', 'prodi' => 'Ilmu Aktuaria', 'angkatan' => 2024, 'gender' => 'Perempuan', 'email' => 'siti@simpres.test'],
            ['nama' => 'Ahmad Fauzi', 'nim' => '2317020077', 'username' => 'fauzi', 'prodi' => 'Sistem Informasi', 'angkatan' => 2023, 'gender' => 'Laki-laki', 'email' => 'fauzi@simpres.test'],
        ];

        $mhsObjects = [$mhsAlya];
        foreach ($daftarMhs as $m) {
            $userMhs = User::updateOrCreate(
                ['username' => $m['username']],
                [
                    'nama' => $m['nama'],
                    'nim' => $m['nim'],
                    'email' => $m['email'],
                    'password' => 'Mhs12345',
                    'role' => 'mahasiswa',
                    'prodi' => $m['prodi'],
                    'fakultas' => 'Fakultas Sains dan Teknologi',
                    'angkatan' => $m['angkatan'],
                    'gender' => $m['gender'],
                ]
            );
            $mhsObjects[] = $userMhs;
        }

        // 5. Data Prestasi Contoh (Persis seperti di UI Laporan)
        // Prestasi Alya Putri:
        $p1 = Prestasi::updateOrCreate(
            ['nama_prestasi' => 'Lomba Desain UI/UX Mahasiswa Nasional', 'id_mahasiswa' => $mhsAlya->id],
            [
                'jenis_prestasi' => 'akademik',
                'tingkat_prestasi' => 'nasional',
                'perolehan' => 'juara_1',
                'tahun_perolehan' => 2024,
                'tahun_penyelenggaraan' => 2024,
                'penyelenggara' => 'Universitas Islam Negeri Imam Bonjol Padang',
                'tempat_pelaksanaan' => 'Padang',
                'deskripsi' => 'Kompetisi perancangan UI/UX tingkat mahasiswa nasional se-Indonesia.',
                'status_verifikasi' => 'terverifikasi',
                'skor' => 100.00,
                'id_admin' => $adminData->id,
                'diverifikasi_pada' => now()->subDays(5),
            ]
        );

        Sertifikat::updateOrCreate(
            ['id_prestasi' => $p1->id],
            [
                'file_sertifikat' => 'sertifikat_dummy.pdf',
                'nama_file' => 'Sertifikat_Juara1_UIUX_Alya.pdf',
                'tgl_upload' => '2024-10-10',
            ]
        );

        $p2 = Prestasi::updateOrCreate(
            ['nama_prestasi' => 'Lomba Karya Tulis Ilmiah Sains Terapan', 'id_mahasiswa' => $mhsAlya->id],
            [
                'jenis_prestasi' => 'akademik',
                'tingkat_prestasi' => 'nasional',
                'perolehan' => 'juara_2',
                'tahun_perolehan' => 2024,
                'tahun_penyelenggaraan' => 2024,
                'penyelenggara' => 'Universitas Andalas',
                'tempat_pelaksanaan' => 'Padang',
                'deskripsi' => 'Karya tulis penerapan Internet of Things di bidang pertanian.',
                'status_verifikasi' => 'terverifikasi',
                'skor' => 80.00,
                'id_admin' => $adminData->id,
                'diverifikasi_pada' => now()->subDays(10),
            ]
        );

        $p3 = Prestasi::updateOrCreate(
            ['nama_prestasi' => 'Hackathon Inovasi Sistem Cerdas', 'id_mahasiswa' => $mhsAlya->id],
            [
                'jenis_prestasi' => 'karya_tulis_ilmiah',
                'tingkat_prestasi' => 'nasional',
                'perolehan' => 'juara_3',
                'tahun_perolehan' => 2024,
                'tahun_penyelenggaraan' => 2024,
                'penyelenggara' => 'Kementerian Komunikasi dan Informatika',
                'tempat_pelaksanaan' => 'Jakarta',
                'deskripsi' => 'Membangun purwarupa aplikasi pemantau bencana berbasis AI.',
                'status_verifikasi' => 'terverifikasi',
                'skor' => 60.00,
                'id_admin' => $adminData->id,
                'diverifikasi_pada' => now()->subDays(7),
            ]
        );

        $p4 = Prestasi::updateOrCreate(
            ['nama_prestasi' => 'Festival Tari Kreasi Tradisional Minang', 'id_mahasiswa' => $mhsAlya->id],
            [
                'jenis_prestasi' => 'budaya',
                'tingkat_prestasi' => 'provinsi',
                'perolehan' => 'harapan',
                'tahun_perolehan' => 2023,
                'tahun_penyelenggaraan' => 2023,
                'penyelenggara' => 'Dinas Kebudayaan Sumatera Barat',
                'tempat_pelaksanaan' => 'Padang',
                'deskripsi' => 'Penampilan grup tari tradisional kontemporer.',
                'status_verifikasi' => 'terverifikasi',
                'skor' => 40.00,
                'catatan_revisi' => null,
                'id_admin' => $adminData->id,
                'diverifikasi_pada' => now()->subDays(20),
            ]
        );

        // Notifikasi untuk Alya
        Notifikasi::updateOrCreate(
            ['id_user' => $mhsAlya->id, 'id_prestasi' => $p1->id],
            [
                'judul' => 'Prestasi Berhasil Diverifikasi',
                'pesan' => 'Pengajuan prestasi "Lomba Desain UI/UX Mahasiswa Nasional" telah diverifikasi dengan skor 100.00.',
                'dibaca_pada' => now(),
            ]
        );

        Notifikasi::updateOrCreate(
            ['id_user' => $mhsAlya->id, 'id_prestasi' => $p4->id],
            [
                'judul' => 'Prestasi Berhasil Diverifikasi',
                'pesan' => 'Pengajuan prestasi "Festival Tari Kreasi Tradisional Minang" telah diverifikasi dengan skor 40.00.',
                'dibaca_pada' => null,
            ]
        );

        Notifikasi::updateOrCreate(
            ['id_user' => $mhsAlya->id, 'id_prestasi' => $p3->id],
            [
                'judul' => 'Prestasi Berhasil Diverifikasi',
                'pesan' => 'Pengajuan prestasi "Hackathon Inovasi Sistem Cerdas" telah diverifikasi dengan skor 60.00.',
                'dibaca_pada' => null,
            ]
        );

        // Prestasi tambahan untuk statistik grafik (tahun 2020 s.d. 2025 dan lintas kategori)
        $dataTambahan = [
            ['nama' => 'Turnamen Futsal Pomda Sumbar', 'jenis' => 'olahraga', 'tingkat' => 'provinsi', 'perolehan' => 'juara_1', 'tahun' => 2024, 'peny' => 'BAPOMI'],
            ['nama' => 'Olimpiade Sains Matematika Nasional', 'jenis' => 'akademik', 'tingkat' => 'nasional', 'perolehan' => 'juara_2', 'tahun' => 2023, 'peny' => 'Puspresnas'],
            ['nama' => 'Lomba Fotografi Alam Terbuka', 'jenis' => 'seni', 'tingkat' => 'kabupaten_kota', 'perolehan' => 'juara_3', 'tahun' => 2023, 'peny' => 'UKM Seni'],
            ['nama' => 'International Student IoT Expo', 'jenis' => 'karya_tulis_ilmiah', 'tingkat' => 'internasional', 'perolehan' => 'finalis', 'tahun' => 2024, 'peny' => 'IEEE Student Branch'],
            ['nama' => 'Kejuaraan Pencak Silat Daerah', 'jenis' => 'olahraga', 'tingkat' => 'provinsi', 'perolehan' => 'juara_1', 'tahun' => 2022, 'peny' => 'IPSI Sumbar'],
            ['nama' => 'Kompetisi Debat Bahasa Arab Nasional', 'jenis' => 'keagamaan', 'tingkat' => 'nasional', 'perolehan' => 'juara_1', 'tahun' => 2023, 'peny' => 'UIN Maulana Malik Ibrahim'],
            ['nama' => 'Lomba Startup Mahasiswa Digital', 'jenis' => 'karya_tulis_ilmiah', 'tingkat' => 'nasional', 'perolehan' => 'juara_2', 'tahun' => 2022, 'peny' => 'Kemenkop UKM'],
            ['nama' => 'National English Speech Contest', 'jenis' => 'keagamaan', 'tingkat' => 'nasional', 'perolehan' => 'finalis', 'tahun' => 2021, 'peny' => 'Universitas Indonesia'],
            ['nama' => 'Pekan Ilmiah Fisika Terapan', 'jenis' => 'akademik', 'tingkat' => 'nasional', 'perolehan' => 'juara_3', 'tahun' => 2021, 'peny' => 'UNP'],
            ['nama' => 'Lomba Paduan Suara Mahasiswa', 'jenis' => 'seni', 'tingkat' => 'kabupaten_kota', 'perolehan' => 'harapan', 'tahun' => 2020, 'peny' => 'UIN Imam Bonjol'],
            ['nama' => 'Turnamen Badminton FST Cup', 'jenis' => 'olahraga', 'tingkat' => 'kabupaten_kota', 'perolehan' => 'juara_2', 'tahun' => 2020, 'peny' => 'DEMA FST'],
            ['nama' => 'Paper Presentation Bio-Conservation', 'jenis' => 'akademik', 'tingkat' => 'internasional', 'perolehan' => 'finalis', 'tahun' => 2025, 'peny' => 'ASEAN Bio Society'],
            ['nama' => 'Lomba Esai Lingkungan Hidup', 'jenis' => 'karya_tulis_ilmiah', 'tingkat' => 'provinsi', 'perolehan' => 'juara_3', 'tahun' => 2025, 'peny' => 'DLH Sumbar'],
        ];

        foreach ($dataTambahan as $idx => $dt) {
            $pemilik = $mhsObjects[$idx % count($mhsObjects)];
            Prestasi::updateOrCreate(
                ['nama_prestasi' => $dt['nama']],
                [
                    'id_mahasiswa' => $pemilik->id,
                    'jenis_prestasi' => $dt['jenis'],
                    'tingkat_prestasi' => $dt['tingkat'],
                    'perolehan' => $dt['perolehan'],
                    'tahun_perolehan' => $dt['tahun'],
                    'tahun_penyelenggaraan' => $dt['tahun'],
                    'penyelenggara' => $dt['peny'],
                    'tempat_pelaksanaan' => 'Kampus / Daring',
                    'deskripsi' => 'Partisipasi dan perolehan penghargaan pada event.',
                    'status_verifikasi' => 'terverifikasi',
                    'skor' => Prestasi::SKOR_PERINGKAT[$dt['perolehan']],
                    'id_admin' => $adminData->id,
                    'diverifikasi_pada' => now()->subMonths(rand(1, 24)),
                ]
            );
        }
    }
}
