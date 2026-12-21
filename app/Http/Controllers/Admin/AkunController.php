<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Validasi pendaftaran akun mahasiswa baru oleh admin.
 */
class AkunController extends Controller
{
    public function index(): View
    {
        $akun = User::query()
            ->where('role', 'mahasiswa')
            ->where('status_akun', 'menunggu')
            ->latest()
            ->get();

        return view('admin.akun.index', compact('akun'));
    }

    public function setujui(User $user): RedirectResponse
    {
        abort_unless($user->isMahasiswa(), 404);

        $user->update(['status_akun' => 'aktif']);

        return back()->with('success', 'Akun '.$user->nama.' disetujui dan sudah bisa digunakan.');
    }

    public function tolak(User $user): RedirectResponse
    {
        abort_unless($user->isMahasiswa(), 404);

        $user->update(['status_akun' => 'ditolak']);

        return back()->with('success', 'Akun '.$user->nama.' ditolak.');
    }
}
