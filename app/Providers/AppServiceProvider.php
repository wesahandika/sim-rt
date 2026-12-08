<?php

namespace App\Providers;

use App\Models\AppSetting;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        View::composer('*', function ($view): void {
            $view->with([
                'appLogoUrl' => AppSetting::logoUrl(),
                'loginWallpaperUrl' => AppSetting::loginWallpaperUrl(),
                'institutionName' => AppSetting::institutionName(),
                'institutionSubtitle' => AppSetting::institutionSubtitle(),
            ]);
        });

        View::composer('layouts.app', function ($view): void {
            $perhatianCount = 0;
            $totalBarangSidebar = 0;
            $totalKategoriSidebar = 0;
            $pendingPengajuanSidebar = 0;
            $unreadPengajuanSidebar = 0;

            if (Schema::hasTable('barangs')) {
                $totalBarangSidebar = Barang::count();
                $perhatianCount = Barang::whereIn('kondisi', ['Perlu Perbaikan', 'Rusak'])->count();
            }

            if (Schema::hasTable('kategoris')) {
                $totalKategoriSidebar = Kategori::count();
            }

            if (Schema::hasTable('pengajuans')) {
                $pendingPengajuanSidebar = Pengajuan::where('status', Pengajuan::STATUS_MENUNGGU)->count();
                if (Auth::check()) {
                    $unreadPengajuanSidebar = Pengajuan::where('user_id', Auth::id())
                        ->where('is_read_by_user', false)
                        ->where('status', '!=', Pengajuan::STATUS_MENUNGGU)
                        ->count();
                }
            }

            $view->with([
                'sidebarTotalBarang' => $totalBarangSidebar,
                'sidebarPerhatianCount' => $perhatianCount,
                'sidebarTotalKategori' => $totalKategoriSidebar,
                'sidebarPendingPengajuan' => $pendingPengajuanSidebar,
                'sidebarUnreadPengajuan' => $unreadPengajuanSidebar,
            ]);
        });
    }
}
