<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Ubah profil sendiri: foto, nama, dan nomor HP.
     * Email, role, jabatan, dan status aktif TIDAK bisa diubah lewat sini (dikendalikan Admin).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:120'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'foto_profil.image' => 'File foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = $request->user();

        $data = [
            'name' => trim($validated['name']),
            'no_hp' => filled($validated['no_hp'] ?? null) ? trim($validated['no_hp']) : null,
        ];

        if ($request->hasFile('foto_profil')) {
            $this->deletePhotoIfExists($user->foto_profil);

            $file = $request->file('foto_profil');
            $ext = strtolower($file->extension() ?: 'jpg');
            $filename = 'u'.$user->id.'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(5)).'.'.$ext;
            $data['foto_profil'] = $file->storeAs('profil', $filename, 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deletePhotoIfExists($user->foto_profil);
            $data['foto_profil'] = null;
        }

        $user->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:5', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 5 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'new_password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->with('open_change_password_modal', true)
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => $validated['new_password'],
        ]);

        return back()->with('success', 'Kata sandi akun Anda berhasil diperbarui! Gunakan kata sandi baru saat login berikutnya.');
    }

    private function deletePhotoIfExists(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
