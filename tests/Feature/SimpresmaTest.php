<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Menguji alur utama sesuai Laporan Pengembangan Proyek (F-01 s.d. F-42)
 * sekaligus menjadi smoke test untuk seluruh halaman Blade.
 */
class SimpresmaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $u = User::factory()->create([
            'role' => 'admin',
            'nim' => null,
            'prodi' => null,
            'angkatan' => null,
        ]);

        Admin::create([
            'id_user' => $u->id,
            'nama' => $u->nama,
            'username' => $u->username,
            'email' => $u->email,
        ]);

        return $u;
    }

    private function mahasiswa(array $o = []): User
    {
        return User::factory()->create($o);
    }

    private function prestasi(User $m, array $o = []): Prestasi
    {
        return Prestasi::create(array_merge([
            'id_mahasiswa' => $m->id,
            'nama_prestasi' => 'Lomba Web Nasional',
            'jenis_prestasi' => 'keagamaan',
            'tingkat_prestasi' => 'nasional',
            'perolehan' => 'juara_1',
            'tahun_perolehan' => 2026,
            'penyelenggara' => 'Kemdikbud',
            'status_verifikasi' => 'menunggu',
        ], $o));
    }

    private function dataForm(array $o = []): array
    {
        return array_merge([
            'nama_prestasi' => 'Hackathon Nasional',
            'jenis_prestasi' => 'keagamaan',
            'tingkat_prestasi' => 'nasional',
            'perolehan' => 'juara_2',
            'tahun_perolehan' => 2026,
            'penyelenggara' => 'Kampus Merdeka',
            'tempat_pelaksanaan' => 'Jakarta',
            'deskripsi' => 'Diikuti 200 tim',
            'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
        ], $o);
    }

    /* ---------- Autentikasi & hak akses ---------- */

    public function test_login_automatically_detects_role(): void
    {
        $m = $this->mahasiswa();
        $admin = $this->admin();

        $this->post('/login', [
            'login' => $m->username, 'password' => 'salah',
        ])->assertSessionHasErrors('login');

        $this->post('/login', [
            'login' => $m->nim, 'password' => 'password',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'login' => $admin->username, 'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_dashboard_route_redirects_by_authenticated_role(): void
    {
        $m = $this->mahasiswa();
        $this->actingAs($m)->get(route('dashboard'))
            ->assertRedirect(route('mahasiswa.dashboard'));

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_mahasiswa_dashboard_shows_database_statuses_and_matching_counts(): void
    {
        $mahasiswa = $this->mahasiswa();
        $this->prestasi($mahasiswa, ['status_verifikasi' => 'terverifikasi', 'skor' => 85]);
        $this->prestasi($mahasiswa, ['status_verifikasi' => 'perlu_perbaikan']);
        $this->prestasi($mahasiswa);

        $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'));

        $response->assertOk()
            ->assertSee('Terverifikasi')
            ->assertSee('Perlu Perbaikan')
            ->assertSee('Menunggu Verifikasi')
            ->assertViewHas('terverifikasi', 1)
            ->assertViewHas('perluPerbaikan', 1)
            ->assertViewHas('dalamProses', 1);
    }

    public function test_quick_login_authenticates_and_redirects_by_role(): void
    {
        $mhs = $this->mahasiswa();
        $this->post(route('login.quick', ['role' => 'mahasiswa']))
            ->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($mhs);

        $this->post('/logout');

        $admin = $this->admin();
        $this->post(route('login.quick', ['role' => 'admin']))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_mahasiswa_cannot_open_admin_area_and_vice_versa(): void
    {
        $this->actingAs($this->mahasiswa())
            ->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs($this->admin())
            ->get(route('mahasiswa.prestasi.index'))->assertForbidden();
    }

    /* ---------- Mahasiswa: input prestasi ---------- */

    public function test_mahasiswa_submits_prestasi_with_certificate_and_optional_docs(): void
    {
        Storage::fake('local');
        $m = $this->mahasiswa();

        // tanpa dokumentasi (opsional)
        $this->actingAs($m)
            ->post(route('mahasiswa.prestasi.store'), $this->dataForm())
            ->assertSessionHasNoErrors();

        $p = Prestasi::firstOrFail();
        $this->assertSame('menunggu', $p->status_verifikasi);
        $this->assertSame('juara_2', $p->perolehan);
        $this->assertCount(1, $p->sertifikat);
        Storage::disk('local')->assertExists($p->sertifikat->first()->file_sertifikat);

        // dengan dokumentasi + keterangan
        $this->actingAs($m)->post(route('mahasiswa.prestasi.store'), $this->dataForm([
            'dokumentasi' => [0 => UploadedFile::fake()->create('foto.jpg', 50, 'image/jpeg')],
            'keterangan_dokumentasi' => [0 => 'Foto bersama sertifikat'],
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('dokumentasi', ['keterangan' => 'Foto bersama sertifikat']);
    }

    public function test_mahasiswa_can_submit_prestasi_via_separate_pages_flow(): void
    {
        Storage::fake('local');
        $m = $this->mahasiswa();

        // 1. Halaman 1: Simpan data prestasi
        $this->actingAs($m)->post(route('mahasiswa.prestasi.post-step1'), [
            'nama_prestasi' => 'Olimpiade Sains Mahasiswa',
            'jenis_prestasi' => 'akademik',
            'tingkat_prestasi' => 'nasional',
            'tahun_perolehan' => 2026,
            'tahun_penyelenggaraan' => 2026,
            'penyelenggara' => 'Kementerian Riset dan Teknologi',
            'tempat_pelaksanaan' => 'Yogyakarta',
            'deskripsi' => 'Kompetisi sains bidang teknologi',
        ])->assertRedirect(route('mahasiswa.upload.sertifikat'))
            ->assertSessionHas('prestasi_draft');

        // 2. Halaman 2: Upload sertifikat dan pilih peringkat
        $this->actingAs($m)->post(route('mahasiswa.upload.sertifikat.post'), [
            'perolehan' => 'juara_1',
            'sertifikat' => UploadedFile::fake()->create('sertifikat-olimpiade.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('mahasiswa.upload.dokumentasi'));

        // 3. Halaman 3: Upload dokumentasi dan finalisasi
        $this->actingAs($m)->post(route('mahasiswa.upload.dokumentasi.post'), [
            'dokumentasi' => [0 => UploadedFile::fake()->create('foto-juara.jpg', 60, 'image/jpeg')],
            'keterangan_dokumentasi' => [0 => 'Penerimaan medali emas'],
        ])->assertRedirect();

        $p = Prestasi::where('nama_prestasi', 'Olimpiade Sains Mahasiswa')->firstOrFail();
        $this->assertSame('juara_1', $p->perolehan);
        $this->assertSame('akademik', $p->jenis_prestasi);
        $this->assertCount(1, $p->sertifikat);
        $this->assertCount(1, $p->dokumentasi);
        $this->assertNull(session('prestasi_draft'));
    }

    public function test_certificate_is_required_and_perolehan_is_validated(): void
    {
        $this->actingAs($this->mahasiswa())
            ->post(route('mahasiswa.prestasi.store'), $this->dataForm([
                'sertifikat' => null,
                'perolehan' => 'bukan-pilihan',
            ]))
            ->assertSessionHasErrors(['sertifikat', 'perolehan']);
    }

    public function test_mahasiswa_cannot_view_other_students_prestasi_or_files(): void
    {
        Storage::fake('local');
        $pemilik = $this->mahasiswa();
        $lain = $this->mahasiswa();

        $this->actingAs($pemilik)
            ->post(route('mahasiswa.prestasi.store'), $this->dataForm());
        $p = Prestasi::firstOrFail();
        $sertifikat = $p->sertifikat->first();

        $this->actingAs($lain)->get(route('mahasiswa.prestasi.show', $p))->assertForbidden();
        $this->actingAs($lain)->get(route('berkas.sertifikat', $sertifikat))->assertForbidden();

        $this->actingAs($pemilik)->get(route('berkas.sertifikat', $sertifikat))->assertOk();
        $this->actingAs($this->admin())->get(route('berkas.sertifikat', $sertifikat))->assertOk();
    }

    /* ---------- Admin: verifikasi, skor, catatan, notifikasi ---------- */

    public function test_admin_verifies_with_score_and_student_gets_notification(): void
    {
        $m = $this->mahasiswa();
        $p = $this->prestasi($m);
        $admin = $this->admin();

        // skor wajib saat terverifikasi
        $this->actingAs($admin)
            ->patch(route('admin.verifikasi.proses', $p), ['status_verifikasi' => 'terverifikasi'])
            ->assertSessionHasErrors('skor');

        $this->actingAs($admin)
            ->patch(route('admin.verifikasi.proses', $p), [
                'status_verifikasi' => 'terverifikasi', 'skor' => 85,
            ])->assertRedirect();

        $p->refresh();
        $this->assertSame('terverifikasi', $p->status_verifikasi);
        $this->assertSame('85.00', $p->skor);
        $this->assertNotNull($p->id_admin);
        $this->assertDatabaseHas('notifikasi', [
            'id_user' => $m->id, 'id_prestasi' => $p->id, 'dibaca_pada' => null,
        ]);

        // sudah diproses -> tidak bisa diverifikasi ulang
        $this->actingAs($admin)
            ->patch(route('admin.verifikasi.proses', $p), [
                'status_verifikasi' => 'ditolak', 'catatan_revisi' => 'x',
            ])->assertForbidden();

        // membuka detail menandai notifikasi sudah dibaca
        $this->actingAs($m)->get(route('mahasiswa.prestasi.show', $p))->assertOk();
        $this->assertDatabaseMissing('notifikasi', ['id_user' => $m->id, 'dibaca_pada' => null]);
    }

    public function test_perlu_perbaikan_requires_note_and_student_can_resubmit(): void
    {
        Storage::fake('local');
        $m = $this->mahasiswa();
        $p = $this->prestasi($m);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch(route('admin.verifikasi.proses', $p), ['status_verifikasi' => 'perlu_perbaikan'])
            ->assertSessionHasErrors('catatan_revisi');

        $this->actingAs($admin)
            ->patch(route('admin.verifikasi.proses', $p), [
                'status_verifikasi' => 'perlu_perbaikan', 'catatan_revisi' => 'Sertifikat buram',
            ]);

        $this->actingAs($m)->get(route('mahasiswa.prestasi.edit', $p))->assertOk();

        $this->actingAs($m)
            ->put(route('mahasiswa.prestasi.update', $p), $this->dataForm([
                'nama_prestasi' => 'Lomba Web Nasional (revisi)',
            ]))->assertSessionHasNoErrors();

        $p->refresh();
        $this->assertSame('menunggu', $p->status_verifikasi);
        $this->assertSame('Lomba Web Nasional (revisi)', $p->nama_prestasi);

        // status menunggu -> tidak boleh diedit lagi
        $this->actingAs($m)->get(route('mahasiswa.prestasi.edit', $p))->assertForbidden();
    }

    /* ---------- Admin: cari, filter, rekap ---------- */

    public function test_admin_search_and_filters(): void
    {
        $a = $this->mahasiswa(['nama' => 'Budi Santoso', 'nim' => '2417020099']);
        $b = $this->mahasiswa(['nama' => 'Citra Dewi', 'nim' => '2417020098']);

        $this->prestasi($a, [
            'nama_prestasi' => 'Juara Coding', 'perolehan' => 'juara_1',
            'status_verifikasi' => 'terverifikasi', 'skor' => 90,
        ]);
        $this->prestasi($b, [
            'nama_prestasi' => 'Peserta Debat', 'perolehan' => 'finalis',
            'tingkat_prestasi' => 'kabupaten_kota', 'status_verifikasi' => 'terverifikasi', 'skor' => 60,
        ]);

        $admin = $this->admin();

        $cari = fn (array $q) => $this->actingAs($admin)->get(route('admin.verifikasi.index', $q));

        $cari(['q' => 'Budi'])->assertSee('Juara Coding')->assertDontSee('Peserta Debat');
        $cari(['q' => '2417020098'])->assertSee('Peserta Debat')->assertDontSee('Juara Coding');
        $cari(['perolehan' => 'finalis'])->assertSee('Peserta Debat')->assertDontSee('Juara Coding');
        $cari(['tingkat_prestasi' => 'nasional'])->assertSee('Juara Coding')->assertDontSee('Peserta Debat');
        $cari(['skor_min' => 80])->assertSee('Juara Coding')->assertDontSee('Peserta Debat');
        $cari(['q' => 'tidak-ada'])->assertSee('Data tidak ditemukan');
    }

    public function test_rekapitulasi_groups_by_selected_criteria(): void
    {
        $m = $this->mahasiswa();
        $this->prestasi($m, ['status_verifikasi' => 'terverifikasi', 'skor' => 95]);
        $this->prestasi($m, ['status_verifikasi' => 'terverifikasi', 'skor' => 75, 'tingkat_prestasi' => 'kabupaten_kota']);
        $this->prestasi($m, ['status_verifikasi' => 'menunggu']);

        $admin = $this->admin();

        foreach (['kategori', 'tingkat', 'tahun', 'prodi', 'perolehan', 'skor'] as $k) {
            $this->actingAs($admin)
                ->get(route('admin.rekapitulasi', ['kelompok' => $k]))
                ->assertOk();
        }

        // bawaan: hanya data terverifikasi (2 dari 3)
        $this->actingAs($admin)
            ->get(route('admin.rekapitulasi', ['kelompok' => 'tingkat']))
            ->assertSee('Nasional')->assertSee('Kabupaten/Kota');

        $this->actingAs($admin)
            ->get(route('admin.rekapitulasi', ['kelompok' => 'tingkat', 'tahun_perolehan' => 1999]))
            ->assertSee('Data tidak tersedia');
    }

    public function test_excel_export_returns_table_file(): void
    {
        $mahasiswa = $this->mahasiswa(['prodi' => 'Sistem Informasi']);
        $this->prestasi($mahasiswa, ['nama_prestasi' => 'Prestasi Ekspor Excel']);

        $admin = $this->admin();

        $rekapitulasi = $this->actingAs($admin)
            ->get(route('admin.rekapitulasi', ['export' => 'excel']));

        $rekapitulasi->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->assertStringContainsString('Prestasi Ekspor Excel', $rekapitulasi->streamedContent());
        $this->assertStringContainsString('<table', $rekapitulasi->streamedContent());

        $dataMahasiswa = $this->actingAs($admin)
            ->get(route('admin.mahasiswa.index', ['export' => 'excel']));

        $dataMahasiswa->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->assertStringContainsString($mahasiswa->nama, $dataMahasiswa->streamedContent());
        $this->assertStringContainsString('<table', $dataMahasiswa->streamedContent());
    }

    public function test_rekapitulasi_pages_render_status_and_zero_score_from_database(): void
    {
        $mahasiswa = $this->mahasiswa(['prodi' => 'Sistem Informasi']);
        $this->prestasi($mahasiswa, [
            'nama_prestasi' => 'Prestasi Skor Nol',
            'status_verifikasi' => 'terverifikasi',
            'skor' => 0,
        ]);
        $this->prestasi($mahasiswa, [
            'nama_prestasi' => 'Prestasi Menunggu',
            'status_verifikasi' => 'menunggu',
            'skor' => 85,
        ]);

        $rekapitulasiPages = [
            [$this->admin(), 'admin.rekapitulasi'],
            [User::factory()->create(['role' => 'pimpinan', 'prodi' => null]), 'pimpinan.rekapitulasi'],
        ];

        foreach ($rekapitulasiPages as [$pengguna, $route]) {
            $this->actingAs($pengguna)
                ->get(route($route))
                ->assertOk()
                ->assertSeeText('Terverifikasi')
                ->assertSeeText('Menunggu Verifikasi')
                ->assertSeeText('0,00')
                ->assertDontSee('85,00');
        }
    }

    public function test_rekapitulasi_program_study_filters_only_include_students(): void
    {
        $this->mahasiswa(['prodi' => 'Teknik Informatika']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'prodi' => 'Prodi Admin',
        ]);
        $pimpinan = User::factory()->create([
            'role' => 'pimpinan',
            'prodi' => 'Prodi Pimpinan',
        ]);

        foreach ([[$admin, 'admin.rekapitulasi'], [$pimpinan, 'pimpinan.rekapitulasi']] as [$pengguna, $route]) {
            $this->actingAs($pengguna)
                ->get(route($route))
                ->assertOk()
                ->assertSee('Teknik Informatika')
                ->assertDontSee('Prodi Admin')
                ->assertDontSee('Prodi Pimpinan');
        }
    }

    /* ---------- Smoke test halaman ---------- */

    public function test_all_pages_render(): void
    {
        Storage::fake('local');
        $m = $this->mahasiswa();
        $this->actingAs($m)->post(route('mahasiswa.prestasi.store'), $this->dataForm([
            'dokumentasi' => [0 => UploadedFile::fake()->create('foto.jpg', 50, 'image/jpeg')],
        ]));
        $p = Prestasi::firstOrFail();
        $admin = $this->admin();

        foreach ([
            route('mahasiswa.dashboard'),
            route('mahasiswa.prestasi.index'),
            route('mahasiswa.prestasi.create'),
            route('mahasiswa.upload.sertifikat'),
            route('mahasiswa.upload.dokumentasi'),
            route('mahasiswa.prestasi.show', $p),
            route('mahasiswa.notifikasi.index'),
            route('profil.show'),
        ] as $url) {
            $this->actingAs($m)->get($url)->assertOk();
        }

        foreach ([
            route('admin.dashboard'),
            route('admin.rekapitulasi'),
            route('admin.verifikasi.index'),
            route('admin.verifikasi.show', $p),
            route('admin.mahasiswa.index'),
            route('admin.mahasiswa.create'),
            route('admin.mahasiswa.show', $m),
            route('admin.mahasiswa.edit', $m),
            route('admin.akun.index'),
            route('profil.show'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_student_profile_form_shows_only_allowed_programs_of_study(): void
    {
        $student = $this->mahasiswa();

        $response = $this->actingAs($student)->get(route('profil.edit'));

        $response->assertOk()
            ->assertSee('for="prodi"', false)
            ->assertSee('id="prodi" name="prodi"', false)
            ->assertSee('<option value="Sistem Informasi"', false)
            ->assertSee('<option value="Matematika"', false)
            ->assertSee('<option value="Ilmu Aktuaria"', false)
            ->assertDontSee('<option value="Teknik Informatika"', false)
            ->assertDontSee('<option value="Sains Informasi Geografi"', false)
            ->assertDontSee('<option value="Fisika"', false)
            ->assertDontSee('<option value="Biologi"', false);
    }

    public function test_student_profile_update_accepts_allowed_programs_of_study(): void
    {
        $student = $this->mahasiswa();

        foreach (['Sistem Informasi', 'Matematika', 'Ilmu Aktuaria'] as $program) {
            $this->actingAs($student)
                ->put(route('profil.update'), [
                    'nama' => $student->nama,
                    'email' => $student->email,
                    'nim' => $student->nim,
                    'prodi' => $program,
                ])
                ->assertRedirect(route('profil.show'));

            $this->assertDatabaseHas('users', [
                'id' => $student->id,
                'prodi' => $program,
            ]);
        }
    }

    public function test_student_profile_update_rejects_program_outside_allowed_list(): void
    {
        $student = $this->mahasiswa();

        $this->actingAs($student)
            ->put(route('profil.update'), [
                'nama' => $student->nama,
                'email' => $student->email,
                'nim' => $student->nim,
                'prodi' => 'Teknik Informatika',
            ])
            ->assertSessionHasErrors('prodi');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'prodi' => 'Sistem Informasi',
        ]);
    }

    /* ---------- Admin: manajemen mahasiswa ---------- */

    public function test_admin_creates_student_account(): void
    {
        $this->actingAs($this->admin())->post(route('admin.mahasiswa.store'), [
            'nama' => 'Mahasiswa Baru', 'nim' => '2417029999', 'username' => 'mhsbaru',
            'email' => 'baru@example.test', 'password' => 'rahasia123',
            'prodi' => 'Sistem Informasi', 'angkatan' => 2024,
        ])->assertSessionHasNoErrors();

        $baru = User::where('nim', '2417029999')->firstOrFail();

        $this->assertSame('mahasiswa', $baru->role);
        $this->assertTrue(Hash::check('rahasia123', $baru->password));
    }

    /* ---------- Landing guard, Daftar Akun & Ganti Sandi ---------- */

    public function test_initial_guest_is_redirected_to_landing_page_before_auth_pages(): void
    {
        $this->get(route('login'))->assertRedirect(route('landing'));
        $this->get(route('register'))->assertRedirect(route('landing'));
        $this->get(route('password.forgot'))->assertRedirect(route('landing'));
        $this->get(route('dashboard'))->assertRedirect(route('landing'));

        $this->get(route('landing'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.forgot'))->assertOk();
    }

    public function test_new_student_registration_waits_for_admin_validation(): void
    {
        $this->get(route('landing'))->assertOk();

        $response = $this->post(route('register.process'), [
            'nama' => 'Mahasiswa Daftar',
            'nim' => '2417028888',
            'username' => 'mhsdaftar',
            'email' => 'daftar@example.test',
            'prodi' => 'Ilmu Aktuaria',
            'angkatan' => 2024,
            'no_hp' => '081234567890',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $user = User::where('nim', '2417028888')->firstOrFail();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame('Ilmu Aktuaria', $user->prodi);
        $this->assertSame('menunggu', $user->status_akun);

        $this->post('/login', [
            'login' => $user->username, 'password' => 'sandibaru123',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.akun.index'))
            ->assertOk()
            ->assertSee('Mahasiswa Daftar');

        $this->actingAs($admin)
            ->patch(route('admin.akun.setujui', $user))
            ->assertRedirect();

        $this->assertSame('aktif', $user->fresh()->status_akun);

        $this->post('/logout');

        $this->post('/login', [
            'login' => $user->username, 'password' => 'sandibaru123',
        ])->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_user_can_reset_password_with_matching_account_details(): void
    {
        $mahasiswa = $this->mahasiswa(['username' => 'mhsreset', 'email' => 'reset@example.test']);

        $this->get(route('landing'))->assertOk();

        $this->post(route('password.forgot.process'), [
            'login' => 'mhsreset',
            'email' => 'salah@example.test',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertSessionHasErrors('login');

        $this->post(route('password.forgot.process'), [
            'login' => 'mhsreset',
            'email' => 'reset@example.test',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('sandibaru123', $mahasiswa->fresh()->password));
    }

    public function test_logout_redirects_back_to_login_page(): void
    {
        $mahasiswa = $this->mahasiswa();

        $this->actingAs($mahasiswa)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('login'))->assertOk();
    }

    public function test_google_login_requires_env_configuration_and_authenticates_users(): void
    {
        $this->get(route('landing'))->assertOk();

        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('login.google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => '/auth/google/callback',
        ]);

        $redirectResponse = $this->get(route('login.google'));
        $redirectResponse->assertRedirectContains('https://accounts.google.com/o/oauth2/v2/auth');

        $state = session('google_oauth_state');
        $this->assertNotEmpty($state);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-token'], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'email' => 'googlemhs@uinib.ac.id',
                'name' => 'Mahasiswa Google',
            ], 200),
        ]);

        $this->get(route('login.google.callback', [
            'state' => $state,
            'code' => 'fake-code',
        ]))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->assertDatabaseHas('users', [
            'email' => 'googlemhs@uinib.ac.id',
            'nama' => 'Mahasiswa Google',
            'role' => 'mahasiswa',
            'status_akun' => 'menunggu',
        ]);
    }

    public function test_revision_notification_links_to_edit_page(): void
    {
        $mahasiswa = $this->mahasiswa();
        $admin = $this->admin();
        $prestasi = $this->prestasi($mahasiswa, [
            'nama_prestasi' => 'Lomba Revisi',
            'status_verifikasi' => 'menunggu',
        ]);

        $this->actingAs($admin)->patch(route('admin.verifikasi.proses', $prestasi), [
            'status_verifikasi' => 'perlu_perbaikan',
            'catatan_revisi' => 'Mohon unggah ulang sertifikat yang lebih jelas.',
        ])->assertRedirect(route('admin.verifikasi.show', $prestasi));

        $this->actingAs($mahasiswa)->get(route('mahasiswa.notifikasi.index'))
            ->assertOk()
            ->assertSee('Perlu Perbaikan')
            ->assertSee('Buka Halaman Perbaikan')
            ->assertSee(route('mahasiswa.prestasi.edit', $prestasi), false);
    }

    public function test_admin_profile_update_validates_name_email_and_phone_format(): void
    {
        $admin = $this->admin();
        $originalName = $admin->nama;
        $originalEmail = $admin->email;

        $this->actingAs($admin)->put(route('profil.update'), [
            'nama' => '123456',
            'username' => $admin->username,
            'email' => 'admin@gmail',
            'no_hp' => 'abcdefgh',
            'gender' => 'Perempuan',
        ])->assertSessionHasErrors(['nama', 'email', 'no_hp']);

        $this->assertSame($originalName, $admin->fresh()->nama);
        $this->assertSame($originalEmail, $admin->fresh()->email);

        $this->actingAs($admin)->put(route('profil.update'), [
            'nama' => 'Aura Maylia',
            'username' => $admin->username,
            'email' => 'aura.baru@gmail.com',
            'no_hp' => '081234567890',
            'gender' => 'Perempuan',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('profil.show'));

        $this->assertSame('Aura Maylia', $admin->fresh()->nama);
        $this->assertSame('aura.baru@gmail.com', $admin->fresh()->email);
        $this->assertSame('081234567890', $admin->fresh()->no_hp);
    }

    public function test_pimpinan_profile_update_validates_name_email_and_phone_format(): void
    {
        $pimpinan = User::factory()->create([
            'role' => 'pimpinan',
            'nama' => 'Selvia Purnama Sari',
            'username' => 'pimpinan01',
            'email' => 'selvia@uinib.ac.id',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($pimpinan)->put(route('profil.update'), [
            'nama' => '123456',
            'username' => $pimpinan->username,
            'email' => 'pimpinan@gmail',
            'no_hp' => 'abcdefgh',
            'gender' => 'Perempuan',
        ])->assertSessionHasErrors(['nama', 'email', 'no_hp']);

        $this->assertSame('Selvia Purnama Sari', $pimpinan->fresh()->nama);
        $this->assertSame('selvia@uinib.ac.id', $pimpinan->fresh()->email);

        $this->actingAs($pimpinan)->put(route('profil.update'), [
            'nama' => 'Selvia Purnama Sari',
            'username' => $pimpinan->username,
            'email' => 'selvia.baru@uinib.ac.id',
            'no_hp' => '081298765432',
            'gender' => 'Perempuan',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('profil.show'));

        $this->assertSame('selvia.baru@uinib.ac.id', $pimpinan->fresh()->email);
        $this->assertSame('081298765432', $pimpinan->fresh()->no_hp);
    }

    public function test_mahasiswa_profile_update_validates_name_email_and_phone_format(): void
    {
        $mahasiswa = $this->mahasiswa([
            'nama' => 'Alya Putri',
            'email' => 'alya@uinib.ac.id',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($mahasiswa)->put(route('profil.update'), [
            'nama' => '123456',
            'nim' => '2417ABC001',
            'prodi' => $mahasiswa->prodi,
            'email' => 'mahasiswa@gmail',
            'no_hp' => 'abcdefgh',
            'gender' => 'Perempuan',
        ])->assertSessionHasErrors(['nama', 'nim', 'email', 'no_hp']);

        $this->assertSame('Alya Putri', $mahasiswa->fresh()->nama);
        $this->assertSame('alya@uinib.ac.id', $mahasiswa->fresh()->email);

        $this->actingAs($mahasiswa)->put(route('profil.update'), [
            'nama' => 'Alya Putri',
            'nim' => '2417020099',
            'prodi' => $mahasiswa->prodi,
            'email' => 'alya.baru@uinib.ac.id',
            'no_hp' => '081298765432',
            'gender' => 'Perempuan',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('profil.show'));

        $this->assertSame('2417020099', $mahasiswa->fresh()->nim);
        $this->assertSame('alya.baru@uinib.ac.id', $mahasiswa->fresh()->email);
        $this->assertSame('081298765432', $mahasiswa->fresh()->no_hp);
    }

    public function test_admin_cannot_save_non_numeric_nim_for_mahasiswa(): void
    {
        $admin = $this->admin();
        $mahasiswa = $this->mahasiswa(['nim' => '2417020010']);

        $this->actingAs($admin)->put(route('admin.mahasiswa.update', $mahasiswa), [
            'nama' => $mahasiswa->nama,
            'nim' => '2417ABC010',
            'username' => $mahasiswa->username,
            'email' => $mahasiswa->email,
            'prodi' => $mahasiswa->prodi,
            'angkatan' => $mahasiswa->angkatan,
        ])->assertSessionHasErrors(['nim']);

        $this->assertSame('2417020010', $mahasiswa->fresh()->nim);
    }

    public function test_prestasi_verified_by_admin_appears_verified_on_pimpinan_page(): void
    {
        $mahasiswa = $this->mahasiswa(['prodi' => 'Sistem Informasi']);
        $prestasi = $this->prestasi($mahasiswa);

        $this->actingAs($this->admin())
            ->patch(route('admin.verifikasi.proses', $prestasi), [
                'status_verifikasi' => 'terverifikasi', 'skor' => 100,
            ])->assertRedirect();

        $pimpinan = User::factory()->create(['role' => 'pimpinan']);

        $this->actingAs($pimpinan)->get(route('pimpinan.prestasi.index'))
            ->assertOk()
            ->assertSee($prestasi->nama_prestasi)
            ->assertSee('Terverifikasi')
            ->assertDontSee('Menunggu Verifikasi');
    }

    public function test_pimpinan_dashboard_renders_category_trend_per_year(): void
    {
        $mahasiswa = $this->mahasiswa(['prodi' => 'Sistem Informasi']);
        $this->prestasi($mahasiswa, ['jenis_prestasi' => 'sains', 'tahun_perolehan' => 2026]);

        $pimpinan = User::factory()->create(['role' => 'pimpinan']);

        $this->actingAs($pimpinan)->get(route('pimpinan.dashboard'))
            ->assertOk()
            ->assertSee('Tren Kategori Prestasi per Tahun')
            ->assertSee('Level Prestasi')
            ->assertSee('Capaian Mahasiswa')
            ->assertSee('Sains');
    }
}
