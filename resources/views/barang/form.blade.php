@extends('layouts.app')

@section('title', $isEdit ? 'Edit Barang' : 'Catat Barang Baru')

@push('styles')
<style>
    .photo-dropzone {
        border: 2px dashed #94a3b8;
        border-radius: 16px;
        background: var(--simrt-surface-alt);
        transition: all 0.2s ease;
    }

    .photo-dropzone.has-photo {
        border-style: solid;
        border-color: #5b9bf0;
        background: var(--simrt-primary-soft);
    }

    .kondisi-option input[type="radio"] {
        display: none;
    }

    .kondisi-option label {
        display: block;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.7rem 0.6rem;
        text-align: center;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.86rem;
        transition: all 0.15s ease;
        background: var(--simrt-surface);
        color: var(--simrt-text);
    }

    [data-theme="dark"] .kondisi-option label {
        border-color: #334155;
    }

    .kondisi-option input[value="Baik"]:checked + label {
        border-color: #16a34a;
        background: rgba(22, 163, 74, 0.14);
        color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.14);
    }

    .kondisi-option input[value="Perlu Perbaikan"]:checked + label {
        border-color: #d97706;
        background: rgba(217, 119, 6, 0.15);
        color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.14);
    }

    .kondisi-option input[value="Rusak"]:checked + label {
        border-color: #dc2626;
        background: rgba(220, 38, 38, 0.14);
        color: #ef4444;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14);
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <a href="{{ route('barang.index') }}" class="btn-back-simrt mb-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Barang</span>
            </a>
            <h1 class="h4 fw-bold mt-1 mb-0">
                {{ $isEdit ? 'Edit Data Barang' : 'Catat Barang Baru' }}
            </h1>
        </div>
        @if ($isEdit)
            <span class="badge bg-light text-dark border px-3 py-2 font-monospace">{{ $barang->kode_barang }}</span>
        @endif
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <div class="fw-bold small mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali isian berikut:</div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('barang.update', $barang) : route('barang.store') }}" method="POST" enctype="multipart/form-data" id="barangForm">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-4">
            {{-- Kolom Foto Barang (di atas saat dibuka di HP agar petugas langsung bisa jepret!) --}}
            <div class="col-lg-5 order-lg-2">
                <div class="card-simrt p-3 p-md-4 sticky-lg-top" style="top: 84px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-camera-fill text-success me-1"></i> Foto Barang</h2>
                        <span class="badge bg-light text-muted border">Maks. 5 MB</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Ambil foto langsung dari kamera HP atau pilih gambar dari galeri.
                    </p>

                    {{-- Input file tersembunyi (1 untuk kamera langsung, 1 untuk galeri, dikirim via input utama) --}}
                    <input type="file" name="foto_barang" id="fotoMainInput" accept="image/*" class="d-none">
                    <input type="file" id="fotoCameraInput" accept="image/*" capture="environment" class="d-none">
                    <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">

                    <div id="photoDropzone" class="photo-dropzone p-3 text-center {{ $barang->foto_url ? 'has-photo' : '' }}">
                        <div id="previewWrapper" class="{{ $barang->foto_url ? '' : 'd-none' }}">
                            <img id="photoPreview" src="{{ $barang->foto_url ?? '' }}" alt="Preview Foto Barang" class="img-fluid rounded-3 shadow-sm mb-2" style="max-height: 280px; object-fit: contain; background: #fff;">
                            <div class="small text-muted mb-2" id="photoMeta">
                                {{ $barang->foto_url ? 'Foto tersimpan saat ini' : '' }}
                            </div>
                        </div>

                        <div id="emptyPhotoState" class="{{ $barang->foto_url ? 'd-none' : '' }} py-4">
                            <i class="bi bi-camera fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            <div class="fw-semibold small text-dark">Belum ada foto dipilih</div>
                            <div class="text-muted" style="font-size: 0.78rem;">Format JPG, PNG, atau WEBP</div>
                        </div>

                        <div class="d-grid gap-2 mt-2">
                            <button type="button" class="btn btn-simrt py-2" id="btnOpenCamera">
                                <i class="bi bi-camera-fill me-1"></i> Ambil Foto dari Kamera
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-2 rounded-3" id="btnOpenGallery">
                                <i class="bi bi-image me-1"></i> Pilih Foto dari Galeri / File
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-3 {{ $barang->foto_url ? '' : 'd-none' }}" id="btnRemovePhoto">
                                <i class="bi bi-trash3 me-1"></i> Hapus Foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Data Barang --}}
            <div class="col-lg-7 order-lg-1">
                <div class="card-simrt p-3 p-md-4">
                    <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">
                        <i class="bi bi-clipboard2-data-fill text-success me-1"></i> Informasi Barang
                    </h2>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="nama_barang" class="form-label fw-semibold small">
                                Nama Barang <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" placeholder="Contoh: AC Split Daikin 2 PK, Kursi Tunggu Stainless" required autofocus>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kode_barang" class="form-label fw-semibold small d-flex justify-content-between">
                                <span>Kode Barang</span>
                                <span class="text-muted fw-normal">Opsional / Otomatis</span>
                            </label>
                            <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $isEdit ? $barang->kode_barang : '') }}" placeholder="Kosongkan agar otomatis ({{ $suggestedKode }})">
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if (! $isEdit)
                                <div class="form-text" style="font-size: 0.74rem;">Jika dikosongkan, sistem otomatis membuat kode sesuai kategori.</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="kategori" class="form-label fw-semibold small mb-0">
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                @if (auth()->user()->isAdmin())
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold" style="font-size: 0.76rem;" data-bs-toggle="modal" data-bs-target="#quickAddKategoriModal">
                                            <i class="bi bi-plus-circle-fill me-1"></i>Kategori Baru
                                        </button>
                                        <a href="{{ route('kategori.index') }}" class="text-muted text-decoration-none" style="font-size: 0.74rem;" title="Kelola semua kategori">
                                            <i class="bi bi-gear"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoriList as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori', $barang->kategori) === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="jumlah" class="form-label fw-semibold small">
                                Jumlah <span class="text-danger">*</span>
                            </label>
                            <input type="number" min="1" max="100000" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah', $barang->jumlah ?? 1) }}" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="satuan" class="form-label fw-semibold small">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <input type="text" list="satuanList" class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan ?? 'Unit') }}" placeholder="Unit / Buah / Set" required>
                            <datalist id="satuanList">
                                @foreach ($satuanList as $sat)
                                    <option value="{{ $sat }}"></option>
                                @endforeach
                            </datalist>
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="tanggal_catat" class="form-label fw-semibold small">
                                Tanggal Catat <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_catat') is-invalid @enderror" id="tanggal_catat" name="tanggal_catat" value="{{ old('tanggal_catat', $barang->tanggal_catat?->format('Y-m-d') ?? now()->toDateString()) }}" required>
                            @error('tanggal_catat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="lokasi_ruangan" class="form-label fw-semibold small">
                                Lokasi / Ruangan <span class="text-danger">*</span>
                            </label>
                            <input type="text" list="lokasiList" class="form-control @error('lokasi_ruangan') is-invalid @enderror" id="lokasi_ruangan" name="lokasi_ruangan" value="{{ old('lokasi_ruangan', $barang->lokasi_ruangan) }}" placeholder="Contoh: Poli Penyakit Dalam Lt. 2, IGD, Ruang Melati" required>
                            <datalist id="lokasiList">
                                @foreach ($lokasiSuggestions as $lok)
                                    <option value="{{ $lok }}"></option>
                                @endforeach
                            </datalist>
                            @error('lokasi_ruangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small d-block">
                                Kondisi Barang <span class="text-danger">*</span>
                            </label>
                            @php
                                $selectedKondisi = old('kondisi', $barang->kondisi ?? 'Baik');
                            @endphp
                            <div class="row g-2">
                                <div class="col-4 kondisi-option">
                                    <input type="radio" name="kondisi" id="kondisiBaik" value="Baik" @checked($selectedKondisi === 'Baik') required>
                                    <label for="kondisiBaik">
                                        <i class="bi bi-check-circle-fill d-block fs-5 mb-1"></i>Baik
                                    </label>
                                </div>
                                <div class="col-4 kondisi-option">
                                    <input type="radio" name="kondisi" id="kondisiPerbaikan" value="Perlu Perbaikan" @checked($selectedKondisi === 'Perlu Perbaikan')>
                                    <label for="kondisiPerbaikan">
                                        <i class="bi bi-wrench-adjustable d-block fs-5 mb-1"></i>Perlu Perbaikan
                                    </label>
                                </div>
                                <div class="col-4 kondisi-option">
                                    <input type="radio" name="kondisi" id="kondisiRusak" value="Rusak" @checked($selectedKondisi === 'Rusak')>
                                    <label for="kondisiRusak">
                                        <i class="bi bi-x-octagon-fill d-block fs-5 mb-1"></i>Rusak
                                    </label>
                                </div>
                            </div>
                            @error('kondisi')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label fw-semibold small">
                                Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span>
                            </label>
                            <textarea name="catatan" id="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror" placeholder="Keterangan merek, kerusakan, jadwal servis, atau kelengkapan barang...">{{ old('catatan', $barang->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('barang.index') }}" class="btn btn-light border rounded-3 px-4 py-2">Batal</a>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4 py-2 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i>
                            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Modal Tambah Kategori Cepat langsung dari Form Barang --}}
    <div class="modal fade" id="quickAddKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4 shadow">
                <form id="quickAddKategoriForm">
                    <div class="modal-header border-bottom py-2 px-3">
                        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-tag-fill text-success me-1"></i> Tambah Kategori</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="mb-2">
                            <label for="quick_nama_kategori" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="quick_nama_kategori" class="form-control form-control-sm" placeholder="Contoh: Linen & Kasur" required>
                        </div>
                        <div class="mb-2">
                            <label for="quick_kode_prefix" class="form-label small fw-semibold">Prefix Kode (Opsional)</label>
                            <input type="text" id="quick_kode_prefix" class="form-control form-control-sm text-uppercase" maxlength="20" placeholder="Otomatis, mis. LIN">
                        </div>
                        <div id="quickKategoriError" class="text-danger small d-none"></div>
                    </div>
                    <div class="modal-footer border-top py-2 px-3">
                        <button type="button" class="btn btn-light border btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simrt btn-sm rounded-3" id="quickAddKategoriSubmit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const mainInput = document.getElementById('fotoMainInput');
        const cameraInput = document.getElementById('fotoCameraInput');
        const hapusFotoInput = document.getElementById('hapusFotoInput');
        const btnCamera = document.getElementById('btnOpenCamera');
        const btnGallery = document.getElementById('btnOpenGallery');
        const btnRemove = document.getElementById('btnRemovePhoto');
        const dropzone = document.getElementById('photoDropzone');
        const previewWrapper = document.getElementById('previewWrapper');
        const previewImg = document.getElementById('photoPreview');
        const photoMeta = document.getElementById('photoMeta');
        const emptyState = document.getElementById('emptyPhotoState');

        function renderPreview(file) {
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'File bukan gambar',
                    text: 'Silakan pilih file gambar berformat JPG, PNG, atau WEBP.'
                });
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ukuran terlalu besar',
                    text: 'Maksimal ukuran foto adalah 5 MB.'
                });
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                const sizeKb = Math.round(file.size / 1024);
                const sizeText = sizeKb > 1024 ? (sizeKb / 1024).toFixed(2) + ' MB' : sizeKb + ' KB';
                photoMeta.textContent = `${file.name} (${sizeText})`;
                previewWrapper.classList.remove('d-none');
                emptyState.classList.add('d-none');
                btnRemove.classList.remove('d-none');
                dropzone.classList.add('has-photo');
                hapusFotoInput.value = '0';
            };
            reader.readAsDataURL(file);
        }

        btnCamera.addEventListener('click', () => cameraInput.click());
        btnGallery.addEventListener('click', () => mainInput.click());

        mainInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                renderPreview(this.files[0]);
            }
        });

        cameraInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                // Salin file dari input kamera ke input utama form agar ikut ter-submit
                const dt = new DataTransfer();
                dt.items.add(this.files[0]);
                mainInput.files = dt.files;
                renderPreview(this.files[0]);
            }
        });

        btnRemove.addEventListener('click', function () {
            mainInput.value = '';
            cameraInput.value = '';
            hapusFotoInput.value = '1';
            previewImg.src = '';
            photoMeta.textContent = '';
            previewWrapper.classList.add('d-none');
            emptyState.classList.remove('d-none');
            btnRemove.classList.add('d-none');
            dropzone.classList.remove('has-photo');
        });

        // Quick Add Kategori via AJAX tanpa reload form barang
        const quickForm = document.getElementById('quickAddKategoriForm');
        const quickErr = document.getElementById('quickKategoriError');
        const kategoriSelect = document.getElementById('kategori');

        quickForm?.addEventListener('submit', async function (e) {
            e.preventDefault();
            quickErr.classList.add('d-none');

            const nama = document.getElementById('quick_nama_kategori').value.trim();
            const prefix = document.getElementById('quick_kode_prefix').value.trim();
            if (!nama) return;

            const submitBtn = document.getElementById('quickAddKategoriSubmit');
            submitBtn.disabled = true;

            try {
                const res = await fetch("{{ route('kategori.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        nama_kategori: nama,
                        kode_prefix: prefix || null
                    })
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menambah kategori.');
                    quickErr.textContent = firstErr;
                    quickErr.classList.remove('d-none');
                    return;
                }

                const opt = document.createElement('option');
                opt.value = data.kategori.nama_kategori;
                opt.textContent = data.kategori.nama_kategori;
                opt.selected = true;
                kategoriSelect.appendChild(opt);

                quickForm.reset();
                bootstrap.Modal.getInstance(document.getElementById('quickAddKategoriModal'))?.hide();

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2500
                });
            } catch (err) {
                quickErr.textContent = 'Terjadi kesalahan jaringan.';
                quickErr.classList.remove('d-none');
            } finally {
                submitBtn.disabled = false;
            }
        });
    })();
</script>
@endpush
