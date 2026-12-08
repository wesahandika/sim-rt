<?php

use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active', 'idle.timeout'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/profil/ganti-password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profil/update', [ProfileController::class, 'updateProfile'])->name('profile.update');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Pengajuan Petugas Ruangan (dan bisa diakses semua user login)
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::post('/pengajuan/tandai-dibaca', [PengajuanController::class, 'markAllRead'])->name('pengajuan.mark-read');
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [PengajuanController::class, 'update'])->name('pengajuan.update');
    Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
    Route::post('/pengajuan/{pengajuan}/konfirmasi', [PengajuanController::class, 'confirmReceived'])->name('pengajuan.confirm');

    // Modul Khusus Admin Bagian RT & Super Admin (Petugas Ruangan tidak bisa akses Master Inventaris maupun menu Admin)
    Route::middleware('role:super_admin,admin')->group(function (): void {
        // Master Inventaris Barang RT
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/export/excel', [BarangController::class, 'exportExcel'])->name('barang.export.excel');
        Route::get('/barang/export/csv', [BarangController::class, 'exportCsv'])->name('barang.export.csv');
        Route::get('/barang/laporan/cetak', [BarangController::class, 'printReport'])->name('barang.report.print');
        Route::get('/barang/lookup/kode', [BarangController::class, 'lookupByCode'])->name('barang.lookup');
        Route::get('/barang/{barang}', [BarangController::class, 'show'])->name('barang.show');
        Route::get('/barang/{barang}/label', [BarangController::class, 'label'])->name('barang.label');
        Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

        // Pengajuan Masuk & Approval Admin RT
        Route::get('/pengajuan-masuk', [PengajuanController::class, 'adminIndex'])->name('pengajuan.admin.index');
        Route::get('/pengajuan-masuk/export/excel', [PengajuanController::class, 'exportExcel'])->name('pengajuan.export.excel');
        Route::get('/pengajuan-masuk/export/csv', [PengajuanController::class, 'exportCsv'])->name('pengajuan.export.csv');
        Route::post('/pengajuan/{pengajuan}/approve', [PengajuanController::class, 'approve'])->name('pengajuan.approve');
        Route::post('/pengajuan/{pengajuan}/reject', [PengajuanController::class, 'reject'])->name('pengajuan.reject');
        Route::post('/pengajuan/{pengajuan}/complete', [PengajuanController::class, 'complete'])->name('pengajuan.complete');

        // Master Kategori, Pengguna, Jabatan & Role
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::post('/jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
        Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    // Akses Eksklusif Super Admin (Owner) — Logo, Identitas Instansi & Wallpaper Login
    Route::middleware('role:super_admin')->group(function (): void {
        Route::post('/settings/logo', [AppSettingController::class, 'updateLogo'])->name('settings.logo.update');
        Route::post('/settings/logo/reset', [AppSettingController::class, 'resetLogo'])->name('settings.logo.reset');
        Route::post('/settings/wallpaper', [AppSettingController::class, 'updateWallpaper'])->name('settings.wallpaper.update');
        Route::post('/settings/wallpaper/reset', [AppSettingController::class, 'resetWallpaper'])->name('settings.wallpaper.reset');
    });
});

// Proteksi keamanan: URL halaman tidak dikenal (/admin, /wp-admin, /superadmin, dll.) langsung ditendang ke login
Route::fallback(function (Request $request) {
    $path = ltrim($request->path(), '/');

    // Jangan pernah memutus sesi untuk request aset/favicon/well-known/AJAX di latar belakang browser
    $isBackgroundOrAsset = str_starts_with($path, '.well-known')
        || (bool) preg_match('/\.(ico|png|jpe?g|gif|svg|webp|css|js|map|woff2?|ttf|txt|xml)$/i', $path)
        || $request->expectsJson()
        || ! str_contains((string) $request->header('Accept'), 'text/html');

    if ($isBackgroundOrAsset) {
        abort(404);
    }

    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Akses ke URL tidak sah terdeteksi. Demi keamanan, sesi Anda telah diakhiri. Silakan login kembali.',
            ]);
    }

    return redirect()
        ->route('login')
        ->withErrors([
            'email' => 'Halaman yang diminta tidak tersedia. Silakan masuk terlebih dahulu.',
        ]);
});
