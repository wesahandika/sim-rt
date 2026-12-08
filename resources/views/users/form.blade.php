@extends('layouts.app')

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    <div class="mb-3">
        <a href="{{ route('users.index') }}" class="btn-back-simrt mb-2">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Pengguna</span>
        </a>
        <h1 class="h4 fw-bold mt-1 mb-0">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $currentJabatan = old('jabatan', $userItem->jabatan);
        $jabatanNames = $jabatans->pluck('nama_jabatan')->all();
    @endphp

    <div class="row">
        <div class="col-lg-9">
            <div class="card-simrt p-3 p-md-4">
                <form action="{{ $isEdit ? route('users.update', $userItem) : route('users.store') }}" method="POST" autocomplete="off">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $userItem->name) }}" placeholder="Contoh: Rina Wulandari" autocomplete="off" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Login <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $userItem->email) }}" placeholder="Contoh: perawat.melati@simrt.rsud.id" autocomplete="off" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="role" class="form-label small fw-semibold mb-0">Role Akses <span class="text-danger">*</span></label>
                                @if (! $isTargetSuperAdmin)
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" style="font-size: 0.76rem;" data-bs-toggle="modal" data-bs-target="#kelolaRoleModal">
                                        <i class="bi bi-plus-circle-fill me-1"></i>Tambah / Kelola Role
                                    </button>
                                @endif
                            </div>
                            @if ($isTargetSuperAdmin)
                                <input type="hidden" name="role" value="{{ \App\Models\User::ROLE_SUPER_ADMIN }}">
                                <div class="form-control bg-light d-flex align-items-center justify-content-between">
                                    <span class="fw-bold"><i class="bi bi-patch-check-fill text-primary me-1"></i> Super Admin</span>
                                    <span class="badge badge-role-superadmin rounded-pill">Permanen</span>
                                </div>
                                <div class="form-text small">Role Super Admin (Owner) terkunci permanen agar tidak berubah.</div>
                            @else
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    @foreach ($roles as $key => $label)
                                        <option value="{{ $key }}" @selected(old('role', $userItem->role) === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="jabatan" class="form-label small fw-semibold mb-0">Jabatan / Unit Ruangan RS</label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" style="font-size: 0.76rem;" data-bs-toggle="modal" data-bs-target="#kelolaJabatanModal">
                                    <i class="bi bi-plus-circle-fill me-1"></i>Tambah / Kelola Jabatan
                                </button>
                            </div>
                            <select name="jabatan" id="jabatan" class="form-select @error('jabatan') is-invalid @enderror">
                                <option value="">-- Pilih Jabatan / Unit --</option>
                                @if (filled($currentJabatan) && ! in_array($currentJabatan, $jabatanNames, true))
                                    <option value="{{ $currentJabatan }}" selected>{{ $currentJabatan }}</option>
                                @endif
                                @foreach ($jabatans as $jab)
                                    <option value="{{ $jab->nama_jabatan }}" @selected($currentJabatan === $jab->nama_jabatan)>{{ $jab->nama_jabatan }}</option>
                                @endforeach
                            </select>
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label small fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $userItem->no_hp) }}" placeholder="Contoh: 0812-xxxx-xxxx" autocomplete="off">
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            @if ($isTargetSuperAdmin)
                                <input type="hidden" name="is_active" value="1">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch" checked disabled>
                                    <label class="form-check-label small fw-semibold">Akun Aktif (Permanen)</label>
                                </div>
                            @else
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $userItem->is_active ?? true))>
                                    <label class="form-check-label small fw-semibold" for="is_active">Akun Aktif (Dapat Login)</label>
                                </div>
                            @endif
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-bold small">Pengaturan Kata Sandi</div>
                                <small class="text-muted">
                                    {{ $isEdit ? 'Kosongkan kolom di bawah jika tidak ingin mengganti kata sandi.' : 'Minimal 5 karakter. Klik ikon mata untuk melihat kata sandi.' }}
                                </small>
                            </div>
                            @if ($isEdit && $userItem->id !== auth()->id())
                                <button type="button" id="btnResetPasswordForm" class="btn btn-warning btn-sm rounded-3 fw-semibold px-3 text-dark">
                                    <i class="bi bi-key-fill me-1"></i> Reset Password ke 12345
                                </button>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold">
                                {{ $isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}
                                @if (! $isEdit)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ $isEdit ? 'Isi jika ingin mengganti' : 'Minimal 5 karakter' }}" autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
                                <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password" title="Tampilkan / Sembunyikan kata sandi" style="border-radius: 0 10px 10px 0;">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <div class="input-group">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
                                <button class="btn btn-outline-secondary toggle-pw" type="button" data-target="password_confirmation" title="Tampilkan / Sembunyikan kata sandi" style="border-radius: 0 10px 10px 0;">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-light border rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4">
                            <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}
                        </button>
                    </div>
                </form>

                @if ($isEdit && $userItem->id !== auth()->id())
                    <form id="resetPasswordHiddenForm" action="{{ route('users.reset-password', $userItem) }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Tambah & Kelola Role Akses Dinamis --}}
    <div class="modal fade" id="kelolaRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-shield-plus text-primary me-1"></i> Tambah &amp; Kelola Role Akses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="addRoleForm" class="mb-3">
                        <div class="mb-2">
                            <label for="new_role_label" class="form-label small fw-semibold">Nama Role Baru <span class="text-danger">*</span></label>
                            <input type="text" id="new_role_label" class="form-control" placeholder="Misal: Kepala Ruangan, Koordinator Logistik, Teknisi" required>
                        </div>
                        <div class="mb-2">
                            <label for="new_role_level" class="form-label small fw-semibold">Tingkat Hak Akses <span class="text-danger">*</span></label>
                            <select id="new_role_level" class="form-select form-select-sm">
                                <option value="petugas" selected>Level Petugas (Catat &amp; Edit Barang Sendiri)</option>
                                <option value="admin">Level Admin (Kelola Semua Barang, Kategori, Ekspor &amp; Petugas)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-simrt btn-sm rounded-3 w-100" id="btnSubmitRole">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Role
                        </button>
                        <div id="roleError" class="text-danger small mt-1 d-none"></div>
                    </form>

                    <div class="small fw-semibold text-muted mb-2">Daftar Role Tersedia:</div>
                    <div id="roleListGroup" class="list-group list-group-flush border rounded-3 overflow-hidden">
                        @foreach ($roleRecords as $rr)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 role-row" data-slug="{{ $rr->slug }}">
                                <div>
                                    <div class="small fw-semibold">{{ $rr->label }}</div>
                                    <span class="badge {{ $rr->access_level === 'admin' ? 'badge-role-admin' : 'badge-role-petugas' }}" style="font-size: 0.65rem;">
                                        Level {{ $rr->access_level === 'admin' ? 'Admin' : 'Petugas' }}
                                    </span>
                                </div>
                                @if ($rr->is_system)
                                    <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">Bawaan</span>
                                @else
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 py-0 px-2 btn-delete-role" data-url="{{ route('roles.destroy', $rr) }}" data-slug="{{ $rr->slug }}" title="Hapus role">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2">
                    <button type="button" class="btn btn-secondary btn-sm rounded-3 px-3" data-bs-dismiss="modal">Selesai</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah & Kelola Daftar Jabatan RS --}}
    <div class="modal fade" id="kelolaJabatanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-briefcase-fill text-success me-1"></i> Tambah &amp; Kelola Jabatan RS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="addJabatanForm" class="mb-3">
                        <label for="new_nama_jabatan" class="form-label small fw-semibold">Tambah Jabatan / Unit Baru</label>
                        <div class="input-group">
                            <input type="text" id="new_nama_jabatan" class="form-control" placeholder="Misal: Perawat IGD, POS Rawat Inap, Teknisi AC" required>
                            <button type="submit" class="btn btn-simrt px-3" id="btnSubmitJabatan">
                                <i class="bi bi-plus-lg me-1"></i> Tambah
                            </button>
                        </div>
                        <div id="jabatanError" class="text-danger small mt-1 d-none"></div>
                    </form>

                    <div class="small fw-semibold text-muted mb-2">Daftar Jabatan Tersedia:</div>
                    <div id="jabatanListGroup" class="list-group list-group-flush border rounded-3 overflow-hidden">
                        @foreach ($jabatans as $jab)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 jabatan-row" data-id="{{ $jab->id }}" data-name="{{ $jab->nama_jabatan }}">
                                <span class="small fw-medium">{{ $jab->nama_jabatan }}</span>
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 py-0 px-2 btn-delete-jabatan" data-url="{{ route('jabatan.destroy', $jab) }}" data-name="{{ $jab->nama_jabatan }}" title="Hapus jabatan dari daftar">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2">
                    <button type="button" class="btn btn-secondary btn-sm rounded-3 px-3" data-bs-dismiss="modal">Selesai</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle ikon mata untuk Kata Sandi & Konfirmasi
        document.querySelectorAll('.toggle-pw').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });

        // Reset Password ke 12345 dari halaman Edit
        document.getElementById('btnResetPasswordForm')?.addEventListener('click', function () {
            Swal.fire({
                title: 'Reset Password ke 12345?',
                text: 'Password akun {{ $userItem->name }} akan diubah menjadi 12345 agar mudah diingat saat login kembali.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Reset ke 12345',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('resetPasswordHiddenForm')?.submit();
                }
            });
        });

        // Tambah Jabatan RS via AJAX langsung ke dropdown
        const addForm = document.getElementById('addJabatanForm');
        const newInput = document.getElementById('new_nama_jabatan');
        const errEl = document.getElementById('jabatanError');
        const selectJabatan = document.getElementById('jabatan');
        const listGroup = document.getElementById('jabatanListGroup');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        addForm?.addEventListener('submit', async function (e) {
            e.preventDefault();
            errEl.classList.add('d-none');

            const nama = newInput.value.trim();
            if (!nama) return;

            const submitBtn = document.getElementById('btnSubmitJabatan');
            submitBtn.disabled = true;

            try {
                const res = await fetch("{{ route('jabatan.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ nama_jabatan: nama })
                });

                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menambahkan jabatan.');
                    errEl.textContent = msg;
                    errEl.classList.remove('d-none');
                    return;
                }

                // Tambahkan ke dropdown & langsung pilih
                const opt = document.createElement('option');
                opt.value = data.jabatan.nama_jabatan;
                opt.textContent = data.jabatan.nama_jabatan;
                opt.selected = true;
                selectJabatan.appendChild(opt);

                // Tambahkan ke list modal
                const row = document.createElement('div');
                row.className = 'list-group-item d-flex justify-content-between align-items-center py-2 px-3 jabatan-row';
                row.dataset.id = data.jabatan.id;
                row.dataset.name = data.jabatan.nama_jabatan;
                row.innerHTML = `<span class="small fw-medium"></span><button type="button" class="btn btn-outline-danger btn-sm rounded-3 py-0 px-2 btn-delete-jabatan" data-url="/jabatan/${data.jabatan.id}" title="Hapus jabatan dari daftar"><i class="bi bi-trash3"></i></button>`;
                row.querySelector('span').textContent = data.jabatan.nama_jabatan;
                row.querySelector('button').dataset.name = data.jabatan.nama_jabatan;
                listGroup.appendChild(row);

                newInput.value = '';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2200
                });
            } catch (err) {
                errEl.textContent = 'Terjadi kesalahan jaringan.';
                errEl.classList.remove('d-none');
            } finally {
                submitBtn.disabled = false;
            }
        });

        // Hapus Jabatan dari daftar via AJAX
        listGroup?.addEventListener('click', async function (e) {
            const delBtn = e.target.closest('.btn-delete-jabatan');
            if (!delBtn) return;

            const name = delBtn.dataset.name;
            const url = delBtn.dataset.url;
            const row = delBtn.closest('.jabatan-row');

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (res.ok) {
                    row?.remove();
                    Array.from(selectJabatan.options).forEach(opt => {
                        if (opt.value === name && !opt.selected) {
                            opt.remove();
                        }
                    });
                }
            } catch (err) {
                // ignore
            }
        });

        // Tambah & Hapus Role Akses Dinamis via AJAX
        const addRoleForm = document.getElementById('addRoleForm');
        const roleLabelInput = document.getElementById('new_role_label');
        const roleLevelInput = document.getElementById('new_role_level');
        const roleErr = document.getElementById('roleError');
        const roleSelect = document.getElementById('role');
        const roleListGroup = document.getElementById('roleListGroup');

        addRoleForm?.addEventListener('submit', async function (e) {
            e.preventDefault();
            roleErr.classList.add('d-none');

            const label = roleLabelInput.value.trim();
            const level = roleLevelInput.value;
            if (!label) return;

            const btn = document.getElementById('btnSubmitRole');
            btn.disabled = true;

            try {
                const res = await fetch("{{ route('roles.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ label: label, access_level: level })
                });

                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menambah role.');
                    roleErr.textContent = msg;
                    roleErr.classList.remove('d-none');
                    return;
                }

                if (roleSelect) {
                    const opt = document.createElement('option');
                    opt.value = data.role.slug;
                    opt.textContent = data.role.label;
                    opt.selected = true;
                    roleSelect.appendChild(opt);
                }

                const badgeCls = data.role.access_level === 'admin' ? 'badge-role-admin' : 'badge-role-petugas';
                const lvlText = data.role.access_level === 'admin' ? 'Level Admin' : 'Level Petugas';
                const row = document.createElement('div');
                row.className = 'list-group-item d-flex justify-content-between align-items-center py-2 px-3 role-row';
                row.dataset.slug = data.role.slug;
                row.innerHTML = `<div><div class="small fw-semibold role-name-text"></div><span class="badge ${badgeCls}" style="font-size: 0.65rem;">${lvlText}</span></div><button type="button" class="btn btn-outline-danger btn-sm rounded-3 py-0 px-2 btn-delete-role" data-url="/roles/${data.role.id}" data-slug="${data.role.slug}" title="Hapus role"><i class="bi bi-trash3"></i></button>`;
                row.querySelector('.role-name-text').textContent = data.role.label;
                roleListGroup?.appendChild(row);

                roleLabelInput.value = '';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2200
                });
            } catch (err) {
                roleErr.textContent = 'Terjadi kesalahan jaringan.';
                roleErr.classList.remove('d-none');
            } finally {
                btn.disabled = false;
            }
        });

        roleListGroup?.addEventListener('click', async function (e) {
            const delBtn = e.target.closest('.btn-delete-role');
            if (!delBtn) return;

            const slug = delBtn.dataset.slug;
            const url = delBtn.dataset.url;
            const row = delBtn.closest('.role-row');

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (res.ok) {
                    row?.remove();
                    if (roleSelect) {
                        Array.from(roleSelect.options).forEach(opt => {
                            if (opt.value === slug && !opt.selected) opt.remove();
                        });
                    }
                } else {
                    Swal.fire({ icon: 'warning', title: 'Tidak bisa dihapus', text: data.message || 'Role sedang digunakan.' });
                }
            } catch (err) {
                // ignore
            }
        });
    });
</script>
@endpush
