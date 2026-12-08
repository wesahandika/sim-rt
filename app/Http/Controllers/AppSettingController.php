<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AppSettingController extends Controller
{
    public function updateLogo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'institution_name' => ['nullable', 'string', 'max:80'],
            'institution_subtitle' => ['nullable', 'string', 'max:80'],
        ], [
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Format logo harus PNG, JPG, JPEG, atau WEBP.',
            'logo.max' => 'Ukuran file logo maksimal 2 MB.',
        ]);

        if ($request->hasFile('logo')) {
            $oldLogo = AppSetting::getValue('app_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $file = $request->file('logo');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = 'logo-instansi-'.now()->format('YmdHis').'-'.Str::lower(Str::random(4)).'.'.$ext;
            $storedPath = $file->storeAs('logo', $filename, 'public');

            AppSetting::setValue('app_logo', $storedPath);
        }

        if (array_key_exists('institution_name', $validated) && filled($validated['institution_name'])) {
            AppSetting::setValue('institution_name', trim($validated['institution_name']));
        }

        if (array_key_exists('institution_subtitle', $validated) && filled($validated['institution_subtitle'])) {
            AppSetting::setValue('institution_subtitle', trim($validated['institution_subtitle']));
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Logo & identitas instansi berhasil diperbarui dan diterapkan di seluruh aplikasi.');
    }

    public function resetLogo(): RedirectResponse
    {
        $oldLogo = AppSetting::getValue('app_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        AppSetting::setValue('app_logo', null);
        AppSetting::setValue('institution_name', 'BAGIAN RUMAH TANGGA');
        AppSetting::setValue('institution_subtitle', 'SIM-RT Inventaris RS');

        return redirect()
            ->route('users.index')
            ->with('success', 'Logo & identitas instansi dikembalikan ke standar awal.');
    }

    public function updateWallpaper(Request $request): RedirectResponse
    {
        $request->validate([
            'wallpaper' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ], [
            'wallpaper.required' => 'Pilih gambar wallpaper terlebih dahulu.',
            'wallpaper.image' => 'Wallpaper harus berupa file gambar.',
            'wallpaper.mimes' => 'Format wallpaper harus PNG, JPG, JPEG, atau WEBP.',
            'wallpaper.max' => 'Ukuran file wallpaper maksimal 5 MB.',
        ]);

        $old = AppSetting::getValue('login_wallpaper');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        $file = $request->file('wallpaper');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'login-wallpaper-'.now()->format('YmdHis').'-'.Str::lower(Str::random(4)).'.'.$ext;
        $storedPath = $file->storeAs('wallpaper', $filename, 'public');

        AppSetting::setValue('login_wallpaper', $storedPath);

        return redirect()
            ->route('users.index')
            ->with('success', 'Wallpaper halaman Login berhasil diperbarui!');
    }

    public function resetWallpaper(): RedirectResponse
    {
        $old = AppSetting::getValue('login_wallpaper');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        AppSetting::setValue('login_wallpaper', null);

        return redirect()
            ->route('users.index')
            ->with('success', 'Wallpaper halaman Login dikembalikan ke latar bawaan.');
    }
}
