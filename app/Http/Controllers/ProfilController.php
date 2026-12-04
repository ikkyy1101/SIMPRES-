<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pimpinan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    /** Profil & akun pengguna (F-02, F-16). */
    public function show(Request $request): View
    {
        $user = $request->user()->load(['admin', 'pimpinan']);

        return view('profil.show', compact('user'));
    }

    /** Form edit profil sesuai halaman 106 & 118 laporan */
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['admin', 'pimpinan']);

        return view('profil.edit', [
            'user' => $user,
            'prodiList' => User::PROGRAM_STUDI,
        ]);
    }

    /** Simpan pembaruan profil */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'nama' => ['required', 'string', 'max:150', 'regex:/^(?=.*\pL)[\pL\s.\',-]+$/u'],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['nullable', 'string', 'max:30', 'regex:/^[+]?[0-9\s\-]{8,20}$/'],
        ];

        if ($user->isMahasiswa()) {
            $rules['nim'] = ['required', 'string', 'max:30', 'regex:/^[0-9]+$/', Rule::unique('users')->ignore($user->id)];
            $rules['prodi'] = ['required', 'string', Rule::in(User::PROGRAM_STUDI)];
            $rules['fakultas'] = ['nullable', 'string', 'max:100'];
            $rules['angkatan'] = ['nullable', 'integer', 'min:2000', 'max:'.(date('Y') + 1)];
        } else {
            $rules['username'] = ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)];
        }

        $messages = [
            'nama.regex' => 'Nama hanya boleh berisi huruf dan tidak boleh berupa angka.',
            'nim.regex' => 'NIM hanya boleh berisi angka dan tidak boleh mengandung huruf.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email harus menyertakan domain yang valid (contoh: admin@gmail.com).',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka (8-20 digit) dan tidak boleh mengandung huruf.',
        ];

        $validated = $request->validate($rules, $messages);

        $user->update($validated);

        if ($user->isAdmin()) {
            Admin::updateOrCreate(
                ['id_user' => $user->id],
                [
                    'nama' => $user->nama,
                    'username' => $user->username,
                    'email' => $user->email,
                    'no_hp' => $user->no_hp,
                ]
            );
        } elseif ($user->isPimpinan()) {
            Pimpinan::updateOrCreate(
                ['id_user' => $user->id],
                [
                    'nama' => $user->nama,
                    'username' => $user->username,
                    'email' => $user->email,
                    'no_hp' => $user->no_hp,
                    'gender' => $user->gender,
                ]
            );
        }

        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
