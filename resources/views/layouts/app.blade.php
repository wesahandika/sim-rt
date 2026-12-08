<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIM-RT</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-simrt.png') }}">

    {{-- Inisialisasi tema sebelum render agar tidak berkedip --}}
    <script>
        (function () {
            const saved = localStorage.getItem('simrt-theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
            document.documentElement.setAttribute('data-bs-theme', 'light');
            if (localStorage.getItem('simrt-sidebar') === 'hidden') document.documentElement.classList.add('sidebar-hidden');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --simrt-primary: #1e56a8;
            --simrt-primary-dark: #143f80;
            --simrt-primary-soft: #eef4fd;
            --simrt-accent: #0e9f8e;
            --simrt-sidebar-bg: #0a1f3f;
            --simrt-sidebar-border: #1c3a68;
            --simrt-sidebar-width: 272px;
            --simrt-bg: #f1f5f9;
            --simrt-surface: #ffffff;
            --simrt-surface-alt: #f8fafc;
            --simrt-border: #e2e8f0;
            --simrt-text: #0f172a;
            --simrt-muted: #64748b;
        }

        [data-theme="dark"] {
            --simrt-primary: #1f7fd1;
            --simrt-primary-dark: #1565ab;
            --simrt-primary-soft: rgba(31, 127, 209, 0.12);
            --simrt-accent: #0e9f8e;
            --simrt-bg: #b9e1fa;
            --simrt-surface: #f3faff;
            --simrt-surface-alt: #e2f2fd;
            --simrt-border: #a9d6f3;
            --simrt-text: #0e2a47;
            --simrt-muted: #4a6b8c;
        }
        [data-theme="dark"] body { background: linear-gradient(180deg, #8dcdf6 0%, #bfe4fb 45%, #dff1fd 100%) fixed; }
        [data-theme="dark"] .text-muted { color: #4a6b8c !important; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--simrt-bg);
            color: var(--simrt-text);
            min-height: 100vh;
            padding-bottom: 5.25rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        @media (min-width: 992px) {
            body {
                padding-bottom: 0;
            }
        }

        /* ===== SIDEBAR KIRI ALA RIS PACS ===== */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .simrt-sidebar {
            width: var(--simrt-sidebar-width);
            background: linear-gradient(180deg, #0a1f3f 0%, #0c2a52 100%);
            color: #cbd5e1;
            border-right: 1px solid var(--simrt-sidebar-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        @media (min-width: 992px) {
            .simrt-sidebar-desktop {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1020;
                overflow-y: auto;
                overflow-x: hidden;
            }

            .app-main {
                margin-left: var(--simrt-sidebar-width);
                width: calc(100% - var(--simrt-sidebar-width));
            }
        }

        @media (max-width: 991.98px) {
            .app-main {
                width: 100%;
            }
        }

        .sidebar-brand {
            padding: 1.15rem 1.15rem 0.9rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2f6fc4, #0e9f8e);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 0 18px rgba(91, 155, 240, 0.35);
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-logo-img {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            object-fit: cover;
            background: #ffffff;
            padding: 2px;
            box-shadow: 0 0 16px rgba(45, 212, 191, 0.32);
            flex-shrink: 0;
        }

        .sidebar-clock-box {
            margin: 0.9rem 1rem 0.65rem;
            padding: 0.75rem 0.9rem;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid #1e3a5f;
        }

        .sidebar-clock-date {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .sidebar-clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.05rem;
            font-weight: 700;
            color: #2dd4bf;
            letter-spacing: 0.04em;
        }

        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #64748b;
            padding: 0.85rem 1.2rem 0.4rem;
        }

        .sidebar-nav {
            padding: 0 0.75rem 1rem;
            flex: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.72rem;
            padding: 0.64rem 0.85rem;
            margin-bottom: 0.22rem;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: all 0.16s ease;
        }

        .sidebar-link-main {
            display: flex;
            align-items: center;
            gap: 0.72rem;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            color: #94a3b8;
            width: 20px;
            text-align: center;
            transition: color 0.16s ease;
        }

        .sidebar-link:hover {
            background: rgba(45, 212, 191, 0.09);
            color: #ffffff;
        }

        .sidebar-link:hover i {
            color: #2dd4bf;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #0e9f8e 0%, #2f6fc4 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(14, 159, 142, 0.28);
        }

        .sidebar-link.active i {
            color: #ffffff;
        }

        .sidebar-group-toggle {
            width: 100%;
            background: rgba(30, 41, 59, 0.55);
            border: 1px solid #1e3a5f;
            color: #2dd4bf;
            border-radius: 10px;
            padding: 0.62rem 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }

        .sidebar-submenu {
            border-left: 1px solid #1e3a5f;
            margin-left: 1.05rem;
            padding-left: 0.7rem;
            margin-bottom: 0.45rem;
        }

        .sidebar-sublink {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.52rem 0.75rem;
            margin-bottom: 0.2rem;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .sidebar-sublink:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }

        .sidebar-sublink.active {
            background: #0e9f8e;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(14, 159, 142, 0.3);
        }

        .dot-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 0.7rem 0.9rem;
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            background: rgba(8, 13, 25, 0.55);
        }

        .simrt-sidebar { background: linear-gradient(180deg, #2a86d8 0%, #4aa9ea 100%); border-right-color: #6cbcf0; }
        .sidebar-footer { background: rgba(20, 90, 160, 0.35); }
        [data-theme="dark"] .app-topbar { box-shadow: 0 2px 10px rgba(21, 101, 171, 0.10); }

        .simrt-sidebar .sidebar-clock-box { background: rgba(255, 255, 255, 0.18); border-color: rgba(255, 255, 255, 0.35); }
        .simrt-sidebar .sidebar-clock-date { color: #e6f4ff; }
        .simrt-sidebar .sidebar-clock-time { color: #ffffff; }
        .simrt-sidebar .sidebar-group-toggle { background: rgba(255, 255, 255, 0.16); border-color: rgba(255, 255, 255, 0.3); color: #fff; }
        .simrt-sidebar .sidebar-link:hover, .simrt-sidebar .sidebar-sublink:hover { background: rgba(255, 255, 255, 0.18); color: #fff; }
        .simrt-sidebar .sidebar-link.active { background: #ffffff; color: #1565ab; box-shadow: 0 6px 16px rgba(10, 70, 130, 0.25); }
        .simrt-sidebar .sidebar-link.active i { color: #1f7fd1 !important; }
        .simrt-sidebar .sidebar-brand { border-bottom-color: rgba(255, 255, 255, 0.25); }
        .simrt-sidebar .sidebar-brand .text-info { color: #dff2ff !important; }
        .sidebar-footer .btn { background: rgba(255, 255, 255, 0.2) !important; color: #fff !important; border: 1px solid rgba(255, 255, 255, 0.4) !important; }
        .sidebar-footer .btn:hover { background: rgba(255, 255, 255, 0.32) !important; }
        .sidebar-footer .btn-confirm-logout:hover { background: #ef4444 !important; border-color: #ef4444 !important; }

        /* ===== SIDEBAR DAPAT DISEMBUNYIKAN (DESKTOP) ===== */
        @media (min-width: 992px) {
            html.sidebar-hidden .simrt-sidebar-desktop { display: none !important; }
            html.sidebar-hidden .app-main { margin-left: 0; width: 100%; }
        }
        .btn-sidebar-toggle { border: 1px solid var(--simrt-border); background: var(--simrt-surface); color: var(--simrt-text); border-radius: 10px; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; transition: background .15s ease; }
        .btn-sidebar-toggle:hover { background: var(--simrt-primary-soft); color: var(--simrt-primary); }

        /* ===== TOPBAR & THEME TOGGLE ===== */
        .app-topbar {
            background: var(--simrt-surface);
            border-bottom: 1px solid var(--simrt-border);
            padding: 0.75rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 1010;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .btn-theme-toggle {
            border-radius: 999px;
            padding: 0.42rem 0.9rem;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: 1px solid var(--simrt-border);
            background: #0f172a;
            color: #f8fafc;
            transition: all 0.18s ease;
        }

        .btn-theme-toggle:hover {
            background: #1e293b;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.22);
        }

        [data-theme="dark"] .btn-theme-toggle { background: #ffffff; border-color: #a9d6f3; color: #1565ab; }

        [data-theme="dark"] .btn-theme-toggle:hover { background: #e2f2fd; color: #0e4f88; }

        /* ===== TOMBOL KEMBALI TAJAM & MODERN ===== */
        .btn-back-simrt {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.42rem 0.95rem;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            color: #334155;
            background: var(--simrt-surface);
            border: 1.5px solid #cbd5e1;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: all 0.18s ease;
        }

        .btn-back-simrt i {
            transition: transform 0.18s ease;
        }

        .btn-back-simrt:hover {
            color: #ffffff;
            background: var(--simrt-primary);
            border-color: var(--simrt-primary);
            box-shadow: 0 6px 16px rgba(30, 86, 168, 0.28);
            transform: translateY(-1px);
        }

        .btn-back-simrt:hover i {
            transform: translateX(-3px);
        }

        [data-theme="dark"] .btn-back-simrt { color: #1565ab; background: #fff; border-color: #a9d6f3; }

        [data-theme="dark"] .btn-back-simrt:hover { color: #fff; background: #1f7fd1; border-color: #1f7fd1; }

        .btn-simrt {
            background-color: #1e56a8;
            border-color: #1e56a8;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-simrt:hover,
        .btn-simrt:focus {
            background-color: #143f80;
            border-color: #143f80;
            color: #ffffff;
        }

        .btn-outline-simrt {
            color: var(--simrt-primary);
            border-color: #99f6e4;
            background-color: var(--simrt-primary-soft);
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-outline-simrt:hover {
            background-color: #1e56a8;
            border-color: #1e56a8;
            color: #ffffff;
        }

        .card-simrt {
            background: var(--simrt-surface);
            border: 1px solid var(--simrt-border);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .stat-card {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
            text-decoration: none;
            color: inherit;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            border-color: #2dd4bf;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .thumb-barang {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--simrt-border);
            background-color: var(--simrt-surface-alt);
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .thumb-barang:hover {
            transform: scale(1.06);
        }

        .thumb-placeholder {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            border: 1px dashed #64748b;
            background-color: var(--simrt-surface-alt);
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* ===== MODE BIRU LANGIT (tema cerah-adem) ===== */
        [data-theme="dark"] .table-light,
        [data-theme="dark"] .table-simrt thead th { background-color: #d4ebfc !important; color: #27506f !important; border-color: #a9d6f3 !important; }
        [data-theme="dark"] .table { --bs-table-hover-bg: rgba(31, 127, 209, 0.07); }
        [data-theme="dark"] .bg-white { background-color: var(--simrt-surface) !important; }
        [data-theme="dark"] .bg-light { background-color: var(--simrt-surface-alt) !important; }
        [data-theme="dark"] .card-simrt { box-shadow: 0 4px 16px rgba(21, 101, 171, 0.10); }
        [data-theme="dark"] .form-control, [data-theme="dark"] .form-select, [data-theme="dark"] .input-group-text { background-color: #ffffff; border-color: #a9d6f3; color: #0e2a47; }
        [data-theme="dark"] .modal-content { background-color: #f3faff; color: #0e2a47; }
        [data-theme="dark"] .mobile-bottom-nav { background: rgba(243, 250, 255, 0.96); border-top-color: #a9d6f3; }
        [data-theme="dark"] .pagination .page-link { background-color: #fff; border-color: #a9d6f3; color: #1565ab; }
        [data-theme="dark"] .pagination .page-item.disabled .page-link { background-color: #e2f2fd; color: #8fb3d1; }
        .simrt-sidebar .sidebar-link, .simrt-sidebar .sidebar-sublink { color: #f2f9ff; }
        .simrt-sidebar .sidebar-section-label { color: #d4ebfc; }

        /* ===== DATATABLES POLISH ===== */
        div.dt-container .dt-length select {
            border-radius: 8px;
            border-color: #cbd5e1;
            padding: 0.32rem 1.8rem 0.32rem 0.65rem;
            font-weight: 600;
            font-size: 0.85rem;
        }

        div.dt-container .dt-search input {
            border-radius: 9px;
            border-color: #cbd5e1;
            padding: 0.38rem 0.75rem;
            font-size: 0.86rem;
            min-width: 220px;
        }

        div.dt-container .dt-search input:focus,
        div.dt-container .dt-length select:focus {
            border-color: var(--simrt-primary);
            box-shadow: 0 0 0 0.2rem rgba(30, 86, 168, 0.14);
        }

        div.dt-container .dt-info {
            font-size: 0.83rem;
            color: var(--simrt-muted);
            font-weight: 500;
        }

        .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
            font-size: 0.84rem;
            font-weight: 600;
            color: #334155;
        }

        .pagination .page-item.active .page-link {
            background-color: #0e9f8e;
            border-color: #0e9f8e;
            color: #ffffff;
        }

        /* ===== MOBILE BOTTOM NAV ===== */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--simrt-border);
            padding: 0.45rem 0.5rem calc(0.45rem + env(safe-area-inset-bottom));
            box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.06);
        }

        .mobile-bottom-nav .nav-item-mobile {
            flex: 1;
            text-align: center;
            text-decoration: none;
            color: var(--simrt-muted);
            font-size: 0.7rem;
            font-weight: 600;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .mobile-bottom-nav .nav-item-mobile i {
            font-size: 1.2rem;
            line-height: 1.1;
        }

        .mobile-bottom-nav .nav-item-mobile.active {
            color: var(--simrt-primary);
        }

        .mobile-bottom-nav .nav-fab {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1e56a8, #0e9f8e);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: -20px;
            box-shadow: 0 6px 16px rgba(30, 86, 168, 0.35);
            border: 3px solid var(--simrt-surface);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #cbd5e1;
            padding-top: 0.56rem;
            padding-bottom: 0.56rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--simrt-primary);
            box-shadow: 0 0 0 0.2rem rgba(30, 86, 168, 0.14);
        }

        .badge-role-superadmin {
            background-color: #f3e8ff;
            color: #6b21a8;
            border: 1px solid #d8b4fe;
        }

        .badge-role-admin {
            background-color: #ccfbf1;
            color: #143f80;
            border: 1px solid #99f6e4;
        }

        .badge-role-petugas {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .table > :not(caption) > * > * {
            padding-top: 0.78rem;
            padding-bottom: 0.78rem;
        }

        /* Mode TV (Layar Penuh untuk Monitor Kantor RT) */
        body.tv-mode .simrt-sidebar-desktop,
        body.tv-mode .app-topbar,
        body.tv-mode .mobile-bottom-nav {
            display: none !important;
        }

        body.tv-mode .app-main {
            margin-left: 0 !important;
            width: 100% !important;
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $currentUser = auth()->user();
        $sidebarTotalBarang = $sidebarTotalBarang ?? 0;
        $sidebarPerhatianCount = $sidebarPerhatianCount ?? 0;
        $sidebarTotalKategori = $sidebarTotalKategori ?? 0;
        $sidebarPendingPengajuan = $sidebarPendingPengajuan ?? 0;
        $sidebarUnreadPengajuan = $sidebarUnreadPengajuan ?? 0;
    @endphp

    <div class="app-shell">
        {{-- SIDEBAR DESKTOP (Fixed Kiri ala RIS PACS) --}}
        <aside class="simrt-sidebar simrt-sidebar-desktop d-none d-lg-flex">
            @include('layouts.partials.sidebar-content')
        </aside>

        {{-- SIDEBAR MOBILE/TABLET (Offcanvas Drawer) --}}
        <div class="offcanvas offcanvas-start p-0 border-0" tabindex="-1" id="mobileSidebarOffcanvas" style="width: 278px; background: linear-gradient(180deg, #2a86d8 0%, #4aa9ea 100%);">
            <div class="simrt-sidebar w-100 h-100">
                @include('layouts.partials.sidebar-content', ['isMobileDrawer' => true])
            </div>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="app-main d-flex flex-column min-vh-100">
            <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" id="sidebarToggleBtn" class="btn-sidebar-toggle d-none d-lg-inline-flex" title="Tampilkan / Sembunyikan menu" aria-label="Toggle menu"><i class="bi bi-layout-sidebar-inset"></i></button>
                    <button class="btn btn-light border rounded-3 d-lg-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebarOffcanvas" aria-label="Buka Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate" style="font-size: 1rem;">@yield('title', 'Dashboard')</div>
                        <div class="text-muted d-none d-sm-block" style="font-size: 0.73rem;">{{ $institutionName }} • {{ $institutionSubtitle }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    @if ($currentUser->isAdmin())
                        <button type="button" class="btn-sidebar-toggle" data-bs-toggle="modal" data-bs-target="#qrScannerModal" title="Pindai QR / Cari Kode Barang" aria-label="Pindai QR Barang">
                            <i class="bi bi-qr-code-scan"></i>
                        </button>
                    @endif

                    <button type="button" class="btn-sidebar-toggle" data-bs-toggle="modal" data-bs-target="#quickGuideModal" title="Panduan Singkat SIM-RT" aria-label="Panduan Singkat">
                        <i class="bi bi-question-circle"></i>
                    </button>

                    {{-- Tombol Mode Gelap / Terang --}}
                    <button type="button" id="themeToggleBtn" class="btn-theme-toggle" title="Ganti Mode Terang / Biru Langit">
                        <span id="themeToggleIcon">☁️</span>
                        <span id="themeToggleLabel" class="d-none d-sm-inline">Mode Langit</span>
                    </button>

                    {{-- Avatar Profil di Topbar (klik untuk ubah foto) --}}
                    <a href="#" class="d-inline-flex align-items-center text-decoration-none" data-bs-toggle="modal" data-bs-target="#editMyProfileModal" title="Profil &amp; Foto Saya">
                        @include('layouts.partials.avatar', ['u' => $currentUser, 'size' => 36])
                    </a>

                    @if ($currentUser->isAdmin())
                        @if ($sidebarPendingPengajuan > 0 && ! request()->routeIs('pengajuan.admin.*'))
                            <a href="{{ route('pengajuan.admin.index', ['status' => 'Menunggu']) }}" class="btn btn-warning btn-sm rounded-3 px-2 px-md-3 py-2 d-inline-flex align-items-center gap-1 fw-bold text-dark shadow-sm">
                                <i class="bi bi-bell-fill"></i>
                                <span class="d-none d-md-inline">Pengajuan</span>
                                <span class="badge bg-danger rounded-pill">{{ $sidebarPendingPengajuan }}</span>
                            </a>
                        @endif
                    @elseif (! request()->routeIs('dashboard') && ! request()->routeIs('pengajuan.create') && ! request()->routeIs('pengajuan.index'))
                        <a href="{{ route('pengajuan.create') }}" class="btn btn-simrt btn-sm rounded-3 px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm">
                            <i class="bi bi-plus-lg"></i>
                            <span class="d-none d-sm-inline">Buat Pengajuan</span>
                        </a>
                    @endif
                </div>
            </header>

            <main class="container-fluid px-3 px-md-4 py-3 py-md-4 flex-grow-1">
                @if (session('welcome'))
                    <div id="welcomeAutoAlert" class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>{{ session('welcome') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Navigasi Bawah Khusus Mobile --}}
    <nav class="mobile-bottom-nav d-flex d-lg-none align-items-center justify-content-around">
        @if ($currentUser->isAdmin())
            <a href="{{ route('dashboard') }}" class="nav-item-mobile {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('barang.index') }}" class="nav-item-mobile {{ request()->routeIs('barang.index') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                <span>Barang</span>
            </a>
            <a href="{{ route('barang.create') }}" class="nav-item-mobile {{ request()->routeIs('barang.create') ? 'active' : '' }}">
                <span class="nav-fab">
                    <i class="bi bi-camera-fill fs-5"></i>
                </span>
                <span class="fw-bold text-dark">Catat</span>
            </a>
            <a href="{{ route('pengajuan.admin.index') }}" class="nav-item-mobile {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">
                <i class="bi bi-inbox-fill"></i>
                <span>Masuk ({{ $sidebarPendingPengajuan }})</span>
            </a>
            <a href="#" class="nav-item-mobile" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebarOffcanvas">
                <i class="bi bi-list"></i>
                <span>Menu</span>
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="nav-item-mobile {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('pengajuan.index') }}" class="nav-item-mobile {{ request()->routeIs('pengajuan.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('pengajuan.create') }}" class="nav-item-mobile {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}">
                <span class="nav-fab">
                    <i class="bi bi-send-plus-fill fs-5"></i>
                </span>
                <span class="fw-bold text-dark">Ajukan</span>
            </a>
            <a href="#" class="nav-item-mobile" data-bs-toggle="modal" data-bs-target="#changeMyPasswordModal">
                <i class="bi bi-key-fill"></i>
                <span>Sandi</span>
            </a>
            <a href="#" class="nav-item-mobile" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebarOffcanvas">
                <i class="bi bi-list"></i>
                <span>Menu</span>
            </a>
        @endif
    </nav>

    {{-- Modal Detail Barang (Global) --}}
    <div class="modal fade" id="detailBarangModal" tabindex="-1" aria-labelledby="detailBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow">
                <div class="modal-header border-bottom bg-light py-3">
                    <div>
                        <span class="badge bg-dark-subtle text-dark fw-semibold mb-1" id="modalKodeBarang">RT-0000</span>
                        <h5 class="modal-title fw-bold mb-0" id="detailBarangModalLabel">Detail Barang</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div id="modalDetailLoading" class="text-center py-5">
                        <div class="spinner-border text-success" role="status"></div>
                        <p class="text-muted small mt-2 mb-0">Memuat detail barang...</p>
                    </div>

                    <div id="modalDetailContent" class="d-none">
                        <div class="mb-3 text-center bg-light rounded-3 p-2 border position-relative" id="modalFotoWrapper">
                            <a href="#" target="_blank" id="modalFotoLink" title="Klik untuk buka foto ukuran penuh di tab baru">
                                <img id="modalFotoImg" src="" alt="Foto Barang" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                            </a>
                            <div class="mt-2">
                                <a href="#" target="_blank" id="modalFotoFullBtn" class="btn btn-sm btn-outline-secondary rounded-pill">
                                    <i class="bi bi-arrows-fullscreen me-1"></i> Lihat Foto Ukuran Penuh
                                </a>
                            </div>
                        </div>

                        <div id="modalNoFoto" class="d-none text-center py-4 bg-light rounded-3 border mb-3 text-muted">
                            <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                            <span class="small">Belum ada foto untuk barang ini</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-6 col-md-4">
                                <div class="p-2 px-3 bg-light rounded-3 h-100 border">
                                    <small class="text-muted d-block">Kategori</small>
                                    <span class="fw-semibold" id="modalKategori">-</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="p-2 px-3 bg-light rounded-3 h-100 border">
                                    <small class="text-muted d-block">Jumlah</small>
                                    <span class="fw-semibold" id="modalJumlah">-</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="p-2 px-3 bg-light rounded-3 h-100 border">
                                    <small class="text-muted d-block">Kondisi</small>
                                    <span class="badge rounded-pill mt-1" id="modalKondisi">-</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="p-2 px-3 bg-light rounded-3 h-100 border">
                                    <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i>Lokasi / Ruangan</small>
                                    <span class="fw-semibold" id="modalLokasi">-</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="p-2 px-3 bg-light rounded-3 h-100 border">
                                    <small class="text-muted d-block"><i class="bi bi-calendar3 me-1"></i>Tanggal Dicatat</small>
                                    <span class="fw-semibold" id="modalTanggal">-</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 bg-light rounded-3 border">
                                    <small class="text-muted d-block mb-1"><i class="bi bi-chat-left-text me-1"></i>Catatan</small>
                                    <p class="mb-0 small" id="modalCatatan">-</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap justify-content-between gap-2 text-muted small pt-2 border-top">
                                    <span><i class="bi bi-person-badge me-1"></i>Dicatat oleh: <strong class="text-dark" id="modalPencatat">-</strong></span>
                                    <span><i class="bi bi-clock-history me-1"></i>Diperbarui: <span id="modalUpdatedAt">-</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top d-flex justify-content-between flex-wrap gap-2">
                    <a href="#" target="_blank" id="modalLabelBtn" class="btn btn-outline-secondary btn-sm rounded-3">
                        <i class="bi bi-printer me-1"></i> Cetak Label
                    </a>
                    <div class="d-flex gap-2">
                        <a href="#" id="modalEditBtn" class="btn btn-simrt btn-sm rounded-3 px-3">
                            <i class="bi bi-pencil-square me-1"></i> Edit Barang
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm rounded-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Profil & Foto Saya (Semua User: Petugas, Admin, Super Admin) --}}
    <div class="modal fade" id="editMyProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header border-bottom py-3">
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-person-circle text-success me-1"></i> Profil &amp; Foto Saya</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-3 p-md-4">
                        @if ($errors->profile->any())
                            <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->profile->all() as $pErr)
                                        <li>{{ $pErr }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="text-center mb-3">
                            <div id="profilePreviewBox" class="d-inline-block position-relative">
                                @if ($currentUser->foto_profil_url)
                                    <img id="profilePreviewImg" src="{{ $currentUser->foto_profil_url }}" alt="Foto Profil" class="rounded-circle border shadow-sm" style="width: 112px; height: 112px; object-fit: cover;">
                                    <span id="profilePreviewInitial" class="d-none rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 112px; height: 112px; font-size: 2.6rem; background: linear-gradient(135deg, #2f6fc4, #0e9f8e);">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</span>
                                @else
                                    <img id="profilePreviewImg" src="" alt="Foto Profil" class="d-none rounded-circle border shadow-sm" style="width: 112px; height: 112px; object-fit: cover;">
                                    <span id="profilePreviewInitial" class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 112px; height: 112px; font-size: 2.6rem; background: linear-gradient(135deg, #2f6fc4, #0e9f8e);">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</span>
                                @endif
                            </div>

                            <input type="file" name="foto_profil" id="profileFotoInput" accept="image/*" class="d-none">
                            <input type="file" id="profileFotoCamera" accept="image/*" capture="user" class="d-none">
                            <input type="hidden" name="hapus_foto" id="profileHapusFoto" value="0">

                            <div class="d-flex justify-content-center flex-wrap gap-2 mt-3">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold" id="btnProfileGallery">
                                    <i class="bi bi-image me-1"></i> Pilih Foto
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold" id="btnProfileCamera">
                                    <i class="bi bi-camera-fill me-1"></i> Kamera
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 {{ $currentUser->foto_profil_url ? '' : 'd-none' }}" id="btnProfileRemove">
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </div>
                            <div class="form-text small mt-2" id="profileFotoInfo">Format JPG/PNG/WEBP, maksimal 2 MB.</div>
                        </div>

                        <div class="mb-3">
                            <label for="profile_name" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="profile_name" name="name" class="form-control" value="{{ old('name', $currentUser->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="profile_no_hp" class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" id="profile_no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $currentUser->no_hp) }}" placeholder="0812-xxxx-xxxx">
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-muted">Email Login</label>
                                <div class="form-control bg-light small text-truncate" title="{{ $currentUser->email }}">{{ $currentUser->email }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-muted">Jabatan / Role</label>
                                <div class="form-control bg-light small text-truncate">{{ $currentUser->jabatan ?: '-' }} • {{ $currentUser->role_label }}</div>
                            </div>
                        </div>
                        <div class="form-text small">Email, jabatan, dan role hanya dapat diubah oleh Admin / Kepala RT.</div>
                    </div>
                    <div class="modal-footer border-top py-2">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Ganti Password Mandiri (Untuk Semua User: Petugas, Admin, Super Admin) --}}
    <div class="modal fade" id="changeMyPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('profile.password.update') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="modal-header border-bottom py-3">
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-key-fill text-primary me-1"></i> Ganti Kata Sandi Saya</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-3 p-md-4">
                        <p class="small text-muted mb-3">
                            Ubah kata sandi pribadi Anda demi keamanan akun. Jika suatu saat lupa, hubungi Admin / Kepala RT untuk reset ke <code>12345</code>.
                        </p>

                        @if ($errors->hasAny(['current_password', 'new_password']))
                            <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach (['current_password', 'new_password'] as $errField)
                                        @foreach ($errors->get($errField) as $errMsg)
                                            <li>{{ $errMsg }}</li>
                                        @endforeach
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="my_current_password" class="form-label small fw-semibold">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="my_current_password" name="current_password" class="form-control" placeholder="Masukkan kata sandi sekarang" autocomplete="current-password" required>
                                <button class="btn btn-outline-secondary btn-toggle-modal-pw" type="button" data-target="my_current_password" style="border-radius: 0 10px 10px 0;"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="my_new_password" class="form-label small fw-semibold">Kata Sandi Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="my_new_password" name="new_password" class="form-control" placeholder="Minimal 5 karakter" autocomplete="new-password" required>
                                <button class="btn btn-outline-secondary btn-toggle-modal-pw" type="button" data-target="my_new_password" style="border-radius: 0 10px 10px 0;"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="my_new_password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="my_new_password_confirmation" name="new_password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" autocomplete="new-password" required>
                                <button class="btn btn-outline-secondary btn-toggle-modal-pw" type="button" data-target="my_new_password_confirmation" style="border-radius: 0 10px 10px 0;"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="autoIdleLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Auto-Logout otomatis jika tidak ada aktivitas selama 30 menit (1.800.000 ms)
        (function () {
            const IDLE_LIMIT_MS = 30 * 60 * 1000;
            let idleTimer = null;

            function resetIdleTimer() {
                clearTimeout(idleTimer);
                idleTimer = setTimeout(function () {
                    const form = document.getElementById('autoIdleLogoutForm');
                    if (form) {
                        form.submit();
                    } else {
                        window.location.href = "{{ route('login') }}";
                    }
                }, IDLE_LIMIT_MS);
            }

            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (evt) {
                document.addEventListener(evt, resetIdleTimer, { passive: true });
            });
            resetIdleTimer();
        })();
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function () {
            const hidden = document.documentElement.classList.toggle('sidebar-hidden');
            localStorage.setItem('simrt-sidebar', hidden ? 'hidden' : 'shown');
            setTimeout(() => window.dispatchEvent(new Event('resize')), 50);
        });

        // Mode Gelap & Mode Terang
        (function () {
            const btn = document.getElementById('themeToggleBtn');
            const icon = document.getElementById('themeToggleIcon');
            const label = document.getElementById('themeToggleLabel');

            function syncThemeUi(theme) {
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', 'light');
                if (theme === 'dark') {
                    icon.textContent = '☀️';
                    label.textContent = 'Mode Terang';
                } else {
                    icon.textContent = '☁️';
                    label.textContent = 'Mode Langit';
                }
            }

            syncThemeUi(localStorage.getItem('simrt-theme') || 'light');

            btn?.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-theme') || 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                localStorage.setItem('simrt-theme', next);
                syncThemeUi(next);
            });
        })();

        // Auto-hide banner "Selamat datang" setelah 3 detik dengan animasi fade halus
        (function () {
            const welcomeEl = document.getElementById('welcomeAutoAlert');
            if (welcomeEl) {
                setTimeout(function () {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(welcomeEl);
                    bsAlert.close();
                }, 3000);
            }

            // Toggle ikon mata di modal Ganti Password Mandiri
            document.querySelectorAll('.btn-toggle-modal-pw').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const inp = document.getElementById(this.dataset.target);
                    const ic = this.querySelector('i');
                    if (!inp) return;
                    const hide = inp.type === 'password';
                    inp.type = hide ? 'text' : 'password';
                    ic.className = hide ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            });

            @if (session('open_change_password_modal') || $errors->hasAny(['current_password', 'new_password']))
                bootstrap.Modal.getOrCreateInstance(document.getElementById('changeMyPasswordModal')).show();
            @endif

            @if ($errors->profile->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('editMyProfileModal')).show();
            @endif

            // Foto Profil: pilih dari galeri / kamera depan, preview langsung, atau hapus
            (function () {
                const fileInput = document.getElementById('profileFotoInput');
                const camInput = document.getElementById('profileFotoCamera');
                const hapusInput = document.getElementById('profileHapusFoto');
                const img = document.getElementById('profilePreviewImg');
                const initial = document.getElementById('profilePreviewInitial');
                const btnRemove = document.getElementById('btnProfileRemove');
                const info = document.getElementById('profileFotoInfo');

                function showPreview(file) {
                    if (!file || !file.type.startsWith('image/')) return;
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({ icon: 'warning', title: 'Ukuran terlalu besar', text: 'Maksimal ukuran foto profil adalah 2 MB.' });
                        fileInput.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        img.src = ev.target.result;
                        img.classList.remove('d-none');
                        initial.classList.add('d-none');
                        btnRemove.classList.remove('d-none');
                        hapusInput.value = '0';
                        info.textContent = `${file.name} (${Math.round(file.size / 1024)} KB) — klik Simpan Profil untuk menerapkan.`;
                    };
                    reader.readAsDataURL(file);
                }

                document.getElementById('btnProfileGallery')?.addEventListener('click', () => fileInput?.click());
                document.getElementById('btnProfileCamera')?.addEventListener('click', () => camInput?.click());

                fileInput?.addEventListener('change', function () {
                    if (this.files?.[0]) showPreview(this.files[0]);
                });

                camInput?.addEventListener('change', function () {
                    if (this.files?.[0]) {
                        const dt = new DataTransfer();
                        dt.items.add(this.files[0]);
                        fileInput.files = dt.files;
                        showPreview(this.files[0]);
                    }
                });

                btnRemove?.addEventListener('click', function () {
                    fileInput.value = '';
                    camInput.value = '';
                    hapusInput.value = '1';
                    img.src = '';
                    img.classList.add('d-none');
                    initial.classList.remove('d-none');
                    btnRemove.classList.add('d-none');
                    info.textContent = 'Foto akan dihapus setelah klik Simpan Profil.';
                });
            })();

            // Popup SweetAlert2 artistik untuk semua aksi berhasil / gagal (Simpan, Edit, Hapus, Reset, Ganti Password)
            const flashSuccess = @json(session('success'));
            const flashError = @json(session('error'));
            const darkActive = document.documentElement.getAttribute('data-theme') === 'dark';

            if (flashSuccess) {
                let popupTitle = 'Berhasil!';
                const lower = flashSuccess.toLowerCase();
                if (lower.includes('dihapus')) popupTitle = 'Berhasil Dihapus!';
                else if (lower.includes('diperbarui') || lower.includes('diubah')) popupTitle = 'Berhasil Diperbarui!';
                else if (lower.includes('dicatat') || lower.includes('ditambahkan')) popupTitle = 'Berhasil Disimpan!';
                else if (lower.includes('direset')) popupTitle = 'Berhasil Direset!';

                Swal.fire({
                    icon: 'success',
                    title: popupTitle,
                    text: flashSuccess,
                    timer: 2800,
                    timerProgressBar: true,
                    confirmButtonColor: '#1e56a8',
                    confirmButtonText: 'OK',
                    background: darkActive ? '#0f172a' : '#ffffff',
                    color: darkActive ? '#f1f5f9' : '#0f172a'
                });
            } else if (flashError) {
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian!',
                    text: flashError,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup',
                    background: darkActive ? '#0f172a' : '#ffffff',
                    color: darkActive ? '#f1f5f9' : '#0f172a'
                });
            }
        })();

        // Jam Digital Live WIB di Sidebar
        function updateSidebarClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const dateStr = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
            const pad = (n) => String(n).padStart(2, '0');
            const timeStr = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;

            document.querySelectorAll('.js-live-date').forEach(el => el.textContent = dateStr);
            document.querySelectorAll('.js-live-time').forEach(el => el.textContent = timeStr);
        }
        updateSidebarClock();
        setInterval(updateSidebarClock, 1000);

        // Handler Global Modal Detail, Konfirmasi Hapus, Reset Password & Logout SweetAlert2
        document.addEventListener('click', function (e) {
            const detailBtn = e.target.closest('.btn-detail-barang');
            if (detailBtn) {
                e.preventDefault();
                openDetailBarangModal(detailBtn.dataset.url);
                return;
            }

            const logoutBtn = e.target.closest('.btn-confirm-logout');
            if (logoutBtn) {
                e.preventDefault();
                const form = logoutBtn.closest('form');
                Swal.fire({
                    title: 'Keluar dari SIM-RT?',
                    text: 'Apakah Anda yakin ingin keluar dari aplikasi?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed && form) {
                        form.submit();
                    }
                });
                return;
            }

            const resetPwBtn = e.target.closest('.btn-confirm-reset-pw');
            if (resetPwBtn) {
                e.preventDefault();
                const form = resetPwBtn.closest('form');
                const userName = resetPwBtn.dataset.name || 'pengguna ini';
                Swal.fire({
                    title: `Reset Password ${userName}?`,
                    html: 'Password akan direset menjadi <strong class="font-monospace">12345</strong> agar pemilik akun bisa login kembali.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Reset ke 12345',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed && form) {
                        form.submit();
                    }
                });
                return;
            }

            const confirmRecBtn = e.target.closest('.btn-confirm-received');
            if (confirmRecBtn) {
                e.preventDefault();
                const form = confirmRecBtn.closest('form');
                const kode = confirmRecBtn.dataset.kode || 'tiket ini';
                Swal.fire({
                    title: `Konfirmasi Diterima (${kode})?`,
                    text: 'Pastikan barang sudah diterima atau perbaikan telah selesai. Status akan berubah menjadi Selesai.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Sudah Diterima',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed && form) {
                        form.submit();
                    }
                });
                return;
            }

            const deleteBtn = e.target.closest('.btn-confirm-delete');
            if (deleteBtn) {
                e.preventDefault();
                const form = deleteBtn.closest('form');
                const title = deleteBtn.dataset.title || 'Hapus data ini?';
                const text = deleteBtn.dataset.text || 'Data yang sudah dihapus tidak dapat dikembalikan.';

                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed && form) {
                        form.submit();
                    }
                });
            }
        });

        async function openDetailBarangModal(url) {
            const modalEl = document.getElementById('detailBarangModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const loadingEl = document.getElementById('modalDetailLoading');
            const contentEl = document.getElementById('modalDetailContent');

            loadingEl.classList.remove('d-none');
            contentEl.classList.add('d-none');
            modal.show();

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil detail barang.');
                }

                const data = await response.json();

                document.getElementById('modalKodeBarang').textContent = data.kode_barang;
                document.getElementById('detailBarangModalLabel').textContent = data.nama_barang;
                document.getElementById('modalKategori').textContent = data.kategori;
                document.getElementById('modalJumlah').textContent = `${data.jumlah} ${data.satuan}`;
                document.getElementById('modalLokasi').textContent = data.lokasi_ruangan;
                document.getElementById('modalTanggal').textContent = data.tanggal_catat;
                document.getElementById('modalCatatan').textContent = data.catatan;
                document.getElementById('modalPencatat').textContent = data.pencatat;
                document.getElementById('modalUpdatedAt').textContent = data.updated_at;

                const kondisiEl = document.getElementById('modalKondisi');
                kondisiEl.className = `badge rounded-pill mt-1 ${data.kondisi_badge_class}`;
                kondisiEl.innerHTML = `<i class="bi ${data.kondisi_icon} me-1"></i>${data.kondisi}`;

                const fotoWrapper = document.getElementById('modalFotoWrapper');
                const noFoto = document.getElementById('modalNoFoto');
                if (data.foto_url) {
                    document.getElementById('modalFotoImg').src = data.foto_url;
                    document.getElementById('modalFotoLink').href = data.foto_url;
                    document.getElementById('modalFotoFullBtn').href = data.foto_url;
                    fotoWrapper.classList.remove('d-none');
                    noFoto.classList.add('d-none');
                } else {
                    fotoWrapper.classList.add('d-none');
                    noFoto.classList.remove('d-none');
                }

                const modalEditBtn = document.getElementById('modalEditBtn');
                modalEditBtn.href = data.edit_url;
                modalEditBtn.classList.toggle('d-none', data.can_edit === false);
                document.getElementById('modalLabelBtn').href = data.label_url;

                loadingEl.classList.add('d-none');
                contentEl.classList.remove('d-none');
            } catch (err) {
                modal.hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Tidak dapat memuat detail barang saat ini.'
                });
            }
        }
    </script>
    {{-- Modal Panduan Singkat (Otomatis Muncul Sekali di Login Pertama) --}}
    <div class="modal fade" id="quickGuideModal" tabindex="-1" aria-labelledby="quickGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 text-white" style="background: linear-gradient(120deg, #143f80, #1e56a8 60%, #0e9f8e);">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="quickGuideModalLabel">
                            <i class="bi bi-stars me-1"></i> Panduan Cepat SIM-RT (30 Detik)
                        </h5>
                        <div class="small opacity-75">Ringkas, langsung pakai — tanpa baca buku panduan panjang.</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    @if ($currentUser->isAdmin())
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-camera-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">1. Foto &amp; Catat Barang Langsung dari HP</div>
                                    <div class="text-muted small">Buka <strong>Catat Barang Baru</strong>, jepret foto langsung dari kamera HP, pilih kategori &amp; kondisi — kode barang dibuat otomatis.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-info bg-opacity-10 text-info d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-qr-code-scan"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">2. Cetak Label QR &amp; Pindai Seketika</div>
                                    <div class="text-muted small">Cetak stiker QR pada tiap barang, lalu klik ikon <strong>Scan QR</strong> di bar atas untuk langsung melihat detail &amp; lokasi aset.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-file-earmark-excel-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">3. Tinjau Pengajuan &amp; Ekspor Laporan</div>
                                    <div class="text-muted small">Setujui permintaan ruangan (stok otomatis sinkron) dan unduh rekap <strong>Excel (.xlsx)</strong> atau <strong>Cetak A4</strong> kapan saja.</div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-send-plus-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">1. Buat Pengajuan atau Aduan Kerusakan</div>
                                    <div class="text-muted small">Klik <strong>Buat Pengajuan</strong>, pilih barang dari katalog atau ketik manual, lalu foto kondisi langsung pakai kamera HP.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-bell-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">2. Pantau Status &amp; Catatan Admin RT</div>
                                    <div class="text-muted small">Semua pembaruan status (<code>Disetujui</code>, <code>Ditolak</code>, <code>Selesai</code>) tampil otomatis di Beranda Anda.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                    <i class="bi bi-check2-circle"></i>
                                </span>
                                <div>
                                    <div class="fw-bold small">3. Konfirmasi Barang Diterima</div>
                                    <div class="text-muted small">Saat barang sudah sampai atau selesai diperbaiki, klik <strong>Konfirmasi Diterima</strong> agar tiket tercatat tuntas.</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4 d-flex justify-content-between align-items-center">
                    <span class="small text-muted"><i class="bi bi-info-circle me-1"></i>Buka lagi lewat ikon <strong>?</strong> di atas.</span>
                    <button type="button" class="btn btn-simrt px-4 rounded-3" data-bs-dismiss="modal">Siap, Mulai Pakai</button>
                </div>
            </div>
        </div>
    </div>

    @if ($currentUser->isAdmin())
        {{-- Modal Scan QR Kamera HP & Pencarian Kode Barang --}}
        <div class="modal fade" id="qrScannerModal" tabindex="-1" aria-labelledby="qrScannerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 text-white" style="background: linear-gradient(120deg, #143f80, #1e56a8);">
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="qrScannerModalLabel">
                                <i class="bi bi-qr-code-scan me-1"></i> Pindai QR Label Barang
                            </h5>
                            <div class="small opacity-75">Arahkan kamera HP ke stiker QR aset atau ketik kode barang.</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div id="qrReaderBox" class="rounded-3 overflow-hidden border bg-dark bg-opacity-10 mb-3" style="min-height: 220px;"></div>
                        <div id="qrStatusText" class="small text-muted text-center mb-3">Menyiapkan kamera...</div>

                        <div class="border-top pt-3">
                            <label for="qrManualInput" class="form-label small fw-semibold mb-1">Atau ketik / tempel Kode Barang:</label>
                            <form id="qrManualForm" class="input-group">
                                <input type="text" id="qrManualInput" class="form-control font-monospace" placeholder="Contoh: RT-ELK-0001" autocomplete="off">
                                <button type="submit" class="btn btn-simrt px-3">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        // Panduan Singkat Otomatis (1x di login pertama per role)
        (function () {
            const guideEl = document.getElementById('quickGuideModal');
            if (!guideEl) return;
            const roleKey = 'simrt_guide_seen_{{ $currentUser->isAdmin() ? "admin" : "petugas" }}';
            if (!localStorage.getItem(roleKey)) {
                window.addEventListener('load', function () {
                    setTimeout(function () {
                        const modal = bootstrap.Modal.getOrCreateInstance(guideEl);
                        modal.show();
                    }, 450);
                });
            }
            guideEl.addEventListener('hidden.bs.modal', function () {
                localStorage.setItem(roleKey, '1');
            });
        })();

        // Scanner QR Kamera HP + Pencarian Kode Barang (Admin RT & Super Admin)
        @if ($currentUser->isAdmin())
        (function () {
            const modalEl = document.getElementById('qrScannerModal');
            if (!modalEl) return;

            const statusEl = document.getElementById('qrStatusText');
            const manualForm = document.getElementById('qrManualForm');
            const manualInput = document.getElementById('qrManualInput');
            const lookupUrl = "{{ route('barang.lookup') }}";
            let qrInstance = null;
            let isHandling = false;

            function loadQrLib() {
                if (window.Html5Qrcode) return Promise.resolve();
                return new Promise((resolve, reject) => {
                    const s = document.createElement('script');
                    s.src = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js';
                    s.onload = resolve;
                    s.onerror = reject;
                    document.head.appendChild(s);
                });
            }

            async function stopScanner() {
                if (!qrInstance) return;
                try {
                    if (qrInstance.isScanning) await qrInstance.stop();
                    await qrInstance.clear();
                } catch (_) {}
                qrInstance = null;
            }

            async function lookupCode(code) {
                const trimmed = (code || '').trim();
                if (!trimmed || isHandling) return;
                isHandling = true;
                statusEl.className = 'small text-primary text-center mb-3 fw-semibold';
                statusEl.textContent = 'Mencari barang "' + trimmed + '"...';

                try {
                    const res = await fetch(lookupUrl + '?kode=' + encodeURIComponent(trimmed), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    if (res.ok && data.found && data.url) {
                        await stopScanner();
                        statusEl.className = 'small text-success text-center mb-3 fw-semibold';
                        statusEl.textContent = 'Ditemukan: ' + data.nama + ' (' + data.lokasi + '). Membuka detail...';
                        window.location.href = data.url;
                        return;
                    }
                    statusEl.className = 'small text-danger text-center mb-3 fw-semibold';
                    statusEl.textContent = data.message || 'Barang tidak ditemukan.';
                } catch (err) {
                    statusEl.className = 'small text-danger text-center mb-3';
                    statusEl.textContent = 'Gagal menghubungi server. Coba lagi.';
                } finally {
                    setTimeout(() => { isHandling = false; }, 1200);
                }
            }

            modalEl.addEventListener('shown.bs.modal', async function () {
                isHandling = false;
                manualInput.value = '';
                statusEl.className = 'small text-muted text-center mb-3';
                statusEl.textContent = 'Mengaktifkan kamera belakang...';

                try {
                    await loadQrLib();
                    qrInstance = new Html5Qrcode('qrReaderBox');
                    await qrInstance.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 210, height: 210 } },
                        (decodedText) => lookupCode(decodedText),
                        () => {}
                    );
                    statusEl.textContent = 'Arahkan kamera ke kode QR pada label barang.';
                } catch (err) {
                    statusEl.className = 'small text-muted text-center mb-3';
                    statusEl.textContent = 'Kamera tidak tersedia atau izin ditolak. Gunakan kolom ketik kode di bawah.';
                }
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                stopScanner();
            });

            manualForm?.addEventListener('submit', function (e) {
                e.preventDefault();
                lookupCode(manualInput.value);
            });
        })();
        @endif
    </script>
    @stack('scripts')
</body>
</html>