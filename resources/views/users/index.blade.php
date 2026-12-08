@extends('layouts.app')

@section('title', auth()->user()->isSuperAdmin() ? 'Pengguna & Logo RS' : 'Kelola Pengguna')

@section('content')
    @php
        $isSuperAdmin = auth()->user()->isSuperAdmin();
    @endphp

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">
                {{ $isSuperAdmin ? 'Manajemen Pengguna & Identitas Instansi' : 'Manajemen Pengguna Bagian RT' }}
            </h1>
            <p class="text-muted small mb-0">
                {{ $isSuperAdmin ? 'Atur logo resmi instansi tanpa koding serta kelola seluruh akun Admin & Petugas RT.' : 'Kelola akun Admin & Petugas lapangan Bagian Rumah Tangga.' }}
            </p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-simrt rounded-3 px-3 shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna
        </a>
    </div>

    @if ($isSuperAdmin)
        {{-- Kartu Ganti Logo Resmi Instansi Tanpa Koding (Eksklusif Super Admin) --}}
        <div class="card-simrt p-3 p-md-4 mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                    <div id="logoPreviewBox" class="rounded-4 border d-flex align-items-center justify-content-center overflow-hidden bg-light" style="width: 72px; height: 72px;">
                        @if (!empty($appLogoUrl))
                            <img id="logoPreviewImg" src="{{ $appLogoUrl }}" alt="Logo Instansi" class="w-100 h-100" style="object-fit: contain; padding: 4px;">
                        @else
                            <img id="logoPreviewImg" src="" alt="Logo Instansi" class="w-100 h-100 d-none" style="object-fit: contain; padding: 4px;">
                            <i id="logoDefaultIcon" class="bi bi-hospital fs-2 text-success"></i>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="h6 fw-bold mb-0">Logo Resmi Fasilitas Kesehatan (RS / Instansi)</h2>
                            <span class="badge badge-role-superadmin rounded-pill"><i class="bi bi-patch-check-fill me-1"></i>Super Admin</span>
                        </div>
                        <p class="text-muted small mb-0 mt-1">
                            Ubah logo &amp; nama instansi langsung tanpa koding. Otomatis diterapkan ke Sidebar, Halaman Login, Cetak Label, dan Laporan.
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->hasAny(['logo', 'institution_name', 'institution_subtitle']))
                <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mt-3 mb-0">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('settings.logo.update') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end mt-3 pt-3 border-top">
                @csrf
                <input type="file" name="logo" id="logoFileInput" accept="image/png,image/jpeg,image/webp" class="d-none">

                <div class="col-md-4">
                    <label for="institution_name" class="form-label small fw-semibold text-muted mb-1">Nama Instansi / Bagian</label>
                    <input type="text" id="institution_name" name="institution_name" class="form-control form-control-sm" value="{{ old('institution_name', $institutionName) }}" placeholder="Contoh: RSUD CENGKARENG">
                </div>

                <div class="col-md-4">
                    <label for="institution_subtitle" class="form-label small fw-semibold text-muted mb-1">Subjudul Aplikasi</label>
                    <input type="text" id="institution_subtitle" name="institution_subtitle" class="form-control form-control-sm" value="{{ old('institution_subtitle', $institutionSubtitle) }}" placeholder="Contoh: Bagian Rumah Tangga">
                </div>

                <div class="col-md-4 d-flex flex-wrap gap-2">
                    <button type="button" id="btnChooseLogo" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold px-3 py-2">
                        <i class="bi bi-folder2-open me-1"></i> Ganti Logo...
                    </button>
                    <button type="submit" class="btn btn-simrt btn-sm rounded-3 px-3 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Simpan
                    </button>
                    <button type="button" id="btnResetLogoTrigger" class="btn btn-outline-danger btn-sm rounded-3 px-2 py-2" title="Reset ke Logo Standar">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
                <div class="col-12">
                    <small class="text-muted" id="selectedLogoInfo">Format PNG/JPG/WEBP, maks. 2 MB.</small>
                </div>
            </form>

            <form id="resetLogoForm" action="{{ route('settings.logo.reset') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>

        {{-- Kartu Ganti Wallpaper Halaman Login Tanpa Koding (Eksklusif Super Admin) --}}
        <div class="card-simrt p-3 p-md-4 mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div id="wallpaperPreviewBox" class="rounded-4 border overflow-hidden d-flex align-items-center justify-content-center bg-light flex-shrink-0" style="width: 112px; height: 68px;">
                        @if (!empty($loginWallpaperUrl))
                            <img id="wallpaperPreviewImg" src="{{ $loginWallpaperUrl }}" alt="Wallpaper Login" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <img id="wallpaperPreviewImg" src="" alt="Wallpaper Login" class="w-100 h-100 d-none" style="object-fit: cover;">
                            <i id="wallpaperDefaultIcon" class="bi bi-image-fill fs-3 text-info opacity-75"></i>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="h6 fw-bold mb-0">Wallpaper Halaman Login</h2>
                            <span class="badge badge-role-superadmin rounded-pill"><i class="bi bi-patch-check-fill me-1"></i>Super Admin</span>
                        </div>
                        <p class="text-muted small mb-0 mt-1">
                            Ubah latar belakang halaman login (misal foto gedung RSUD) tanpa koding. Format JPG/PNG/WEBP, maks. 5 MB.
                        </p>
                        <small class="text-primary fw-semibold" id="selectedWallpaperInfo"></small>
                    </div>
                </div>

                <form action="{{ route('settings.wallpaper.update') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                    @csrf
                    <input type="file" name="wallpaper" id="wallpaperFileInput" accept="image/png,image/jpeg,image/webp" class="d-none">
                    <button type="button" id="btnChooseWallpaper" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold px-3 py-2">
                        <i class="bi bi-image me-1"></i> Ganti Wallpaper...
                    </button>
                    <button type="submit" id="btnSaveWallpaper" class="btn btn-simrt btn-sm rounded-3 px-3 py-2" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Simpan
                    </button>
                    <button type="button" id="btnResetWallpaperTrigger" class="btn btn-outline-danger btn-sm rounded-3 px-2 py-2" title="Reset Wallpaper Standar">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </form>

                <form id="resetWallpaperForm" action="{{ route('settings.wallpaper.reset') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>

            @error('wallpaper')
                <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mt-3 mb-0">{{ $message }}</div>
            @enderror
        </div>

        <div class="alert alert-primary border-0 rounded-3 small d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-shield-lock-fill fs-5"></i>
            <div><strong>Mode Super Admin (Owner):</strong> Akun Super Admin dilindungi permanen dan <strong>tersembunyi sepenuhnya</strong> dari daftar pengguna saat yang login adalah Admin.</div>
        </div>
    @endif

    {{-- Tabel DataTables Pengguna --}}
    <div class="card-simrt overflow-hidden">
        <div class="table-responsive">
            <table id="usersDataTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="text-center ps-3" style="width: 48px;">No</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Jabatan / Kontak</th>
                        <th>Barang Dicatat</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $idx => $u)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-semibold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @include('layouts.partials.avatar', ['u' => $u, 'size' => 36])
                                    <div>
                                        <div class="fw-bold text-dark">
                                            {{ $u->name }}
                                            @if ($u->id === auth()->id())
                                                <span class="badge bg-light text-secondary border ms-1" style="font-size: 0.68rem;">Anda</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">{{ $u->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $u->role_badge_class }}">
                                    @if ($u->isSuperAdmin())
                                        <i class="bi bi-patch-check-fill me-1"></i>
                                    @endif
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td class="small">
                                <div class="fw-medium text-dark">{{ $u->jabatan ?: '-' }}</div>
                                <div class="text-muted">{{ $u->no_hp ?: '-' }}</div>
                            </td>
                            <td data-order="{{ $u->barangs_count }}">
                                <span class="badge bg-light text-dark border">{{ $u->barangs_count }} item</span>
                            </td>
                            <td>
                                @if ($u->is_active)
                                    <span class="badge bg-success-subtle text-success rounded-pill">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('users.edit', $u) }}" class="btn btn-light border btn-sm rounded-3 text-primary" title="Edit Pengguna">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if ($u->id !== auth()->id())
                                    <form action="{{ route('users.reset-password', $u) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-warning-emphasis btn-confirm-reset-pw"
                                            data-name="{{ $u->name }}"
                                            title="Reset Password ke 12345">
                                            <i class="bi bi-key-fill"></i>
                                        </button>
                                    </form>
                                @endif
                                @if ($u->isSuperAdmin())
                                    <span class="badge bg-light text-muted border ms-1 py-2" title="Dilindungi Permanen">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                @elseif ($u->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                            data-title="Hapus akun {{ $u->name }}?"
                                            data-text="Data barang yang pernah dicatat tidak akan ikut terhapus."
                                            title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Preview Logo sebelum disimpan
        const logoInput = document.getElementById('logoFileInput');
        const btnChooseLogo = document.getElementById('btnChooseLogo');
        const logoImg = document.getElementById('logoPreviewImg');
        const logoIcon = document.getElementById('logoDefaultIcon');
        const logoInfo = document.getElementById('selectedLogoInfo');

        btnChooseLogo?.addEventListener('click', () => logoInput?.click());

        logoInput?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                logoImg.src = ev.target.result;
                logoImg.classList.remove('d-none');
                logoIcon?.classList.add('d-none');
                logoInfo.textContent = `File dipilih: ${file.name} — klik "Simpan" untuk menerapkan.`;
            };
            reader.readAsDataURL(file);
        });

        document.getElementById('btnResetLogoTrigger')?.addEventListener('click', function () {
            Swal.fire({
                title: 'Reset logo ke standar?',
                text: 'Logo kustom akan dihapus dan nama instansi kembali ke standar awal.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('resetLogoForm')?.submit();
                }
            });
        });

        // Preview & Reset Wallpaper Login
        const wpInput = document.getElementById('wallpaperFileInput');
        const wpImg = document.getElementById('wallpaperPreviewImg');
        const wpIcon = document.getElementById('wallpaperDefaultIcon');
        const wpInfo = document.getElementById('selectedWallpaperInfo');
        const wpSaveBtn = document.getElementById('btnSaveWallpaper');

        document.getElementById('btnChooseWallpaper')?.addEventListener('click', () => wpInput?.click());

        wpInput?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                wpImg.src = ev.target.result;
                wpImg.classList.remove('d-none');
                wpIcon?.classList.add('d-none');
                wpInfo.textContent = `Wallpaper dipilih: ${file.name} — klik "Simpan" untuk menerapkan.`;
                if (wpSaveBtn) wpSaveBtn.disabled = false;
            };
            reader.readAsDataURL(file);
        });

        document.getElementById('btnResetWallpaperTrigger')?.addEventListener('click', function () {
            Swal.fire({
                title: 'Reset wallpaper login?',
                text: 'Latar halaman login akan dikembalikan ke gradien bawaan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('resetWallpaperForm')?.submit();
                }
            });
        });

        // DataTables Pengguna (tanpa tombol Awal/Akhir)
        const usersTable = new DataTable('#usersDataTable', {
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                ['10 Data', '25 Data', '50 Data', '100 Data', 'Semua Data']
            ],
            order: [],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 6] }
            ],
            layout: {
                topStart: 'pageLength',
                topEnd: 'search',
                bottomStart: 'info',
                bottomEnd: { paging: { firstLast: false } }
            },
            language: {
                lengthMenu: 'Tampilkan _MENU_ entri',
                search: 'Pencarian Cepat:',
                searchPlaceholder: 'Cari nama, email, jabatan...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ pengguna',
                infoEmpty: 'Menampilkan 0 pengguna',
                infoFiltered: '(difilter dari _MAX_ total pengguna)',
                zeroRecords: 'Tidak ada pengguna yang cocok.',
                paginate: {
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        usersTable.on('order.dt search.dt draw.dt', function () {
            const info = usersTable.page.info();
            let i = info.start + 1;
            usersTable.cells(null, 0, { search: 'applied', order: 'applied', page: 'current' }).every(function () {
                this.data(i++);
            });
        });

        const dtWrapper = document.querySelector('#usersDataTable_wrapper');
        if (dtWrapper) {
            const rows = dtWrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }
    });
</script>
@endpush
