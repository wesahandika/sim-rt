@php
    $currentUser = auth()->user();
    $currentKondisi = request()->query('kondisi', '');
    $collapseId = !empty($isMobileDrawer) ? 'sidebarBarangSubMobile' : 'sidebarBarangSubDesktop';
    $sidebarPendingPengajuan = $sidebarPendingPengajuan ?? 0;
    $sidebarUnreadPengajuan = $sidebarUnreadPengajuan ?? 0;
@endphp

<div class="sidebar-brand d-flex align-items-center justify-content-between gap-2">
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
        @if (!empty($appLogoUrl))
            <img src="{{ $appLogoUrl }}" alt="Logo {{ $institutionName }}" class="brand-logo-img">
        @else
            <span class="brand-icon">
                <i class="bi bi-hospital"></i>
            </span>
        @endif
        <div class="lh-sm min-w-0">
            <div class="fw-bold text-white" style="font-size: 0.86rem; letter-spacing: 0.01em; line-height: 1.2; word-break: break-word;">{{ $institutionName }}</div>
            <div class="text-info fw-semibold" style="font-size: 0.7rem; margin-top: 2px;">{{ $institutionSubtitle }}</div>
        </div>
    </a>
    @if (!empty($isMobileDrawer))
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    @endif
</div>

<div class="sidebar-clock-box">
    <div class="sidebar-clock-date js-live-date">{{ now()->translatedFormat('l, d M Y') }}</div>
    <div class="sidebar-clock-time js-live-time">{{ now()->format('H:i:s') }} WIB</div>
</div>

<nav class="sidebar-nav">
    @if ($currentUser->isAdmin())
        {{-- MENU ADMIN RT & SUPER ADMIN --}}
        <div class="sidebar-section-label">Command Center RT</div>

        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-pie-chart-fill"></i>
                <span>Dashboard Eksekutif</span>
            </span>
        </a>

        <a href="{{ route('pengajuan.admin.index') }}" class="sidebar-link {{ request()->routeIs('pengajuan.admin.*') || request()->routeIs('pengajuan.show') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-inbox-fill text-warning"></i>
                <span>Pengajuan Masuk</span>
            </span>
            @if ($sidebarPendingPengajuan > 0)
                <span class="badge rounded-pill bg-danger" style="font-size: 0.7rem;">{{ $sidebarPendingPengajuan }}</span>
            @endif
        </a>

        <div class="sidebar-section-label">Master Inventaris</div>

        <button class="sidebar-group-toggle mt-1" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="true">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-box-seam-fill"></i>
                <span>Data Barang RT</span>
            </span>
            <i class="bi bi-chevron-down small"></i>
        </button>

        <div class="collapse show" id="{{ $collapseId }}">
            <div class="sidebar-submenu">
                <a href="{{ route('barang.index') }}" class="sidebar-sublink {{ request()->routeIs('barang.index') && $currentKondisi === '' ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                        <span class="dot-indicator" style="background: #2dd4bf;"></span>
                        <span>Daftar Barang</span>
                    </span>
                    <span class="badge rounded-pill bg-dark bg-opacity-50 text-light" style="font-size: 0.7rem;">{{ $sidebarTotalBarang }}</span>
                </a>

                <a href="{{ route('barang.create') }}" class="sidebar-sublink {{ request()->routeIs('barang.create') ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                        <span class="dot-indicator" style="background: #2dd4bf;"></span>
                        <span>+ Catat Barang Baru</span>
                    </span>
                </a>

                <a href="{{ route('barang.index', ['kondisi' => 'Perlu Perbaikan']) }}" class="sidebar-sublink {{ request()->routeIs('barang.index') && $currentKondisi === 'Perlu Perbaikan' ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                        <span class="dot-indicator" style="background: #f59e0b;"></span>
                        <span>Perlu Perbaikan</span>
                    </span>
                </a>

                <a href="{{ route('barang.index', ['kondisi' => 'Rusak']) }}" class="sidebar-sublink {{ request()->routeIs('barang.index') && $currentKondisi === 'Rusak' ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                        <span class="dot-indicator" style="background: #ef4444;"></span>
                        <span>Kondisi Rusak</span>
                    </span>
                    @if ($sidebarPerhatianCount > 0)
                        <span class="badge rounded-pill bg-danger bg-opacity-75" style="font-size: 0.68rem;">{{ $sidebarPerhatianCount }}</span>
                    @endif
                </a>
            </div>
        </div>

        <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-tags-fill"></i>
                <span>Master Kategori</span>
            </span>
            <span class="badge rounded-pill bg-dark bg-opacity-50 text-light" style="font-size: 0.7rem;">{{ $sidebarTotalKategori }}</span>
        </a>

        <div class="sidebar-section-label">Laporan</div>

        <a href="{{ route('barang.report.print') }}" target="_blank" class="sidebar-link">
            <span class="sidebar-link-main">
                <i class="bi bi-printer-fill text-warning"></i>
                <span>Cetak Laporan (A4)</span>
            </span>
        </a>

        <div class="sidebar-section-label">Administrasi &amp; Sistem</div>

        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi {{ $currentUser->isSuperAdmin() ? 'bi-shield-lock-fill text-warning' : 'bi-people-fill' }}"></i>
                <span>{{ $currentUser->isSuperAdmin() ? 'Pengguna & Logo RS' : 'Kelola Pengguna' }}</span>
            </span>
        </a>
    @else
        {{-- MENU PETUGAS RUANGAN (RINGKAS & BERSIH) --}}
        <div class="sidebar-section-label">Layanan Ruangan</div>

        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-house-door-fill"></i>
                <span>Beranda Saya</span>
            </span>
            @if ($sidebarUnreadPengajuan > 0)
                <span class="badge rounded-pill bg-info text-dark" style="font-size: 0.7rem;">{{ $sidebarUnreadPengajuan }}</span>
            @endif
        </a>

        <a href="{{ route('pengajuan.create') }}" class="sidebar-link {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-send-plus-fill text-info"></i>
                <span>+ Buat Pengajuan</span>
            </span>
        </a>

        <a href="{{ route('pengajuan.index') }}" class="sidebar-link {{ request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.show') || request()->routeIs('pengajuan.edit') ? 'active' : '' }}">
            <span class="sidebar-link-main">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Pengajuan Saya</span>
            </span>
            @if ($sidebarUnreadPengajuan > 0)
                <span class="badge rounded-pill bg-danger" style="font-size: 0.7rem;">{{ $sidebarUnreadPengajuan }}</span>
            @endif
        </a>
    @endif
</nav>

<div class="sidebar-footer">
    <a href="#" class="d-flex align-items-center gap-2 mb-2 text-decoration-none" data-bs-toggle="modal" data-bs-target="#editMyProfileModal" title="Klik untuk mengubah foto profil">
        <span class="position-relative flex-shrink-0">
            @include('layouts.partials.avatar', ['u' => $currentUser, 'size' => 38])
            <span class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 15px; height: 15px; background: #0ea5e9; border: 2px solid #0a1f3f;">
                <i class="bi bi-camera-fill text-white" style="font-size: 0.5rem;"></i>
            </span>
        </span>
        <div class="min-w-0 lh-sm">
            <div class="fw-bold text-white text-truncate" style="font-size: 0.82rem;">{{ $currentUser->name }}</div>
            <div class="text-truncate" style="font-size: 0.7rem; color: {{ $currentUser->isSuperAdmin() ? '#e879f9' : '#2dd4bf' }};">
                @if ($currentUser->isSuperAdmin())
                    <i class="bi bi-patch-check-fill me-1"></i>
                @endif
                {{ $currentUser->role_label }}
            </div>
        </div>
    </a>

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm flex-fill rounded-3 d-flex align-items-center justify-content-center gap-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#changeMyPasswordModal" title="Ganti Password" style="background: rgba(125, 190, 240, 0.14); color: #bfe3fb; border: 1px solid rgba(125, 190, 240, 0.28);">
            <i class="bi bi-key-fill"></i>
            <span>Password</span>
        </button>

        <form action="{{ route('logout') }}" method="POST" class="flex-fill d-flex">
            @csrf
            <button type="button" class="btn btn-sm w-100 rounded-3 d-flex align-items-center justify-content-center gap-1 fw-semibold btn-confirm-logout" title="Keluar Aplikasi" style="background: rgba(239, 68, 68, 0.14); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.25);">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div></div>