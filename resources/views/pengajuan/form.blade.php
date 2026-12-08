@extends('layouts.app')

@section('title', $isEdit ? 'Edit Pengajuan' : 'Buat Pengajuan')

@push('styles')
<style>
    .jenis-card input[type="radio"] { display: none; }
    .jenis-card label {
        display: block;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        padding: 0.9rem;
        cursor: pointer;
        transition: all 0.16s ease;
        background: var(--simrt-surface);
    }
    [data-theme="dark"] .jenis-card label { border-color: #334155; }
    .jenis-card input[value="Permintaan Barang Baru"]:checked + label {
        border-color: #0e9f8e;
        background: rgba(14, 159, 142, 0.1);
        box-shadow: 0 0 0 3px rgba(14, 159, 142, 0.14);
    }
    .jenis-card input[value="Aduan Barang Rusak"]:checked + label {
        border-color: #dc2626;
        background: rgba(220, 38, 38, 0.1);
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14);
    }
    .photo-dropzone {
        border: 2px dashed #94a3b8;
        border-radius: 16px;
        background: var(--simrt-surface-alt);
    }
    .photo-dropzone.has-photo {
        border-style: solid;
        border-color: #5b9bf0;
        background: var(--simrt-primary-soft);
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <a href="{{ route('pengajuan.index') }}" class="btn-back-simrt mb-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Riwayat Pengajuan</span>
            </a>
            <h1 class="h4 fw-bold mt-1 mb-0">
                {{ $isEdit ? 'Edit Pengajuan ' . $pengajuan->kode_tiket : 'Buat Pengajuan Barang / Aduan Kerusakan' }}
            </h1>
        </div>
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

    <form action="{{ $isEdit ? route('pengajuan.update', $pengajuan) : route('pengajuan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-4">
            {{-- Kolom Foto Bukti (di atas saat dibuka di HP) --}}
            <div class="col-lg-5 order-lg-2">
                <div class="card-simrt p-3 p-md-4 sticky-lg-top" style="top: 84px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-camera-fill text-success me-1"></i> Foto Bukti / Kondisi</h2>
                        <span class="badge bg-light text-muted border">Maks. 5 MB</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Lampirkan foto kondisi barang rusak atau contoh kebutuhan barang (langsung dari kamera HP atau galeri).
                    </p>

                    <input type="file" name="foto_bukti" id="fotoMainInput" accept="image/*" class="d-none">
                    <input type="file" id="fotoCameraInput" accept="image/*" capture="environment" class="d-none">
                    <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">

                    <div id="photoDropzone" class="photo-dropzone p-3 text-center {{ $pengajuan->foto_bukti_url ? 'has-photo' : '' }}">
                        <div id="previewWrapper" class="{{ $pengajuan->foto_bukti_url ? '' : 'd-none' }}">
                            <img id="photoPreview" src="{{ $pengajuan->foto_bukti_url ?? '' }}" alt="Preview Foto Bukti" class="img-fluid rounded-3 shadow-sm mb-2" style="max-height: 260px; object-fit: contain; background: #fff;">
                            <div class="small text-muted mb-2" id="photoMeta">{{ $pengajuan->foto_bukti_url ? 'Foto bukti tersimpan' : '' }}</div>
                        </div>

                        <div id="emptyPhotoState" class="{{ $pengajuan->foto_bukti_url ? 'd-none' : '' }} py-4">
                            <i class="bi bi-camera fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            <div class="fw-semibold small text-dark">Belum ada foto bukti</div>
                            <div class="text-muted" style="font-size: 0.78rem;">Format JPG, PNG, atau WEBP</div>
                        </div>

                        <div class="d-grid gap-2 mt-2">
                            <button type="button" class="btn btn-simrt py-2" id="btnOpenCamera">
                                <i class="bi bi-camera-fill me-1"></i> Ambil Foto Kamera
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-2 rounded-3" id="btnOpenGallery">
                                <i class="bi bi-image me-1"></i> Pilih dari Galeri / File
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-3 {{ $pengajuan->foto_bukti_url ? '' : 'd-none' }}" id="btnRemovePhoto">
                                <i class="bi bi-trash3 me-1"></i> Hapus Foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Isian Pengajuan --}}
            <div class="col-lg-7 order-lg-1">
                <div class="card-simrt p-3 p-md-4">
                    <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">
                        <i class="bi bi-send-check-fill text-primary me-1"></i> Detail Pengajuan
                    </h2>

                    @php
                        $selectedJenis = old('jenis_pengajuan', $pengajuan->jenis_pengajuan ?? \App\Models\Pengajuan::JENIS_PERMINTAAN);
                    @endphp

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold small d-block">Jenis Pengajuan <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-sm-6 jenis-card">
                                    <input type="radio" name="jenis_pengajuan" id="jenisPermintaan" value="Permintaan Barang Baru" @checked($selectedJenis === 'Permintaan Barang Baru') required>
                                    <label for="jenisPermintaan">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-info-subtle text-info-emphasis p-2 rounded-3"><i class="bi bi-box-arrow-in-down fs-5"></i></span>
                                            <div>
                                                <div class="fw-bold small text-dark">Permintaan Barang Baru</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">Minta stok / pengadaan untuk ruangan</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-sm-6 jenis-card">
                                    <input type="radio" name="jenis_pengajuan" id="jenisAduan" value="Aduan Barang Rusak" @checked($selectedJenis === 'Aduan Barang Rusak')>
                                    <label for="jenisAduan">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-danger-subtle text-danger p-2 rounded-3"><i class="bi bi-tools fs-5"></i></span>
                                            <div>
                                                <div class="fw-bold small text-dark">Aduan Barang Rusak</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">Laporkan kerusakan / butuh perbaikan</div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="barang_id" class="form-label fw-semibold small d-flex justify-content-between">
                                <span>Pilih Barang dari Katalog Inventaris</span>
                                <span class="text-muted fw-normal">Opsional (kosongkan jika ketik manual)</span>
                            </label>
                            <select name="barang_id" id="barang_id" class="form-select">
                                <option value="">-- Ketik Nama Barang Manual (Tidak Ada di Daftar) --</option>
                                @foreach ($barangs as $b)
                                    <option value="{{ $b->id }}"
                                        data-nama="{{ $b->nama_barang }}"
                                        data-satuan="{{ $b->satuan }}"
                                        data-lokasi="{{ $b->lokasi_ruangan }}"
                                        data-stok="{{ $b->jumlah }}"
                                        @selected((string) old('barang_id', $pengajuan->barang_id) === (string) $b->id)>
                                        [{{ $b->kode_barang }}] {{ $b->nama_barang }} — Stok: {{ $b->jumlah }} {{ $b->satuan }} ({{ $b->lokasi_ruangan }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text small" id="barangStokHint">Pilih barang yang sudah terdaftar agar stok/status inventaris otomatis tersinkron saat disetujui Admin RT.</div>
                        </div>

                        <div class="col-12">
                            <label for="nama_barang" class="form-label fw-semibold small">
                                Nama Barang <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $pengajuan->nama_barang) }}" placeholder="Otomatis terisi dari katalog, atau ketik manual jika barang belum ada" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="jumlah" class="form-label fw-semibold small">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="100000" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pengajuan->jumlah ?? 1) }}" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="satuan" class="form-label fw-semibold small">Satuan <span class="text-danger">*</span></label>
                            <input type="text" list="satuanList" id="satuan" name="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan', $pengajuan->satuan ?? 'Unit') }}" required>
                            <datalist id="satuanList">
                                @foreach ($satuanList as $sat)
                                    <option value="{{ $sat }}"></option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="tanggal_pengajuan" class="form-label fw-semibold small">Tanggal Pengajuan <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control @error('tanggal_pengajuan') is-invalid @enderror" value="{{ old('tanggal_pengajuan', $pengajuan->tanggal_pengajuan?->format('Y-m-d') ?? now()->toDateString()) }}" required>
                        </div>

                        <div class="col-12">
                            <label for="lokasi_ruangan" class="form-label fw-semibold small">Ruangan / Unit Pemohon <span class="text-danger">*</span></label>
                            <input type="text" list="lokasiList" id="lokasi_ruangan" name="lokasi_ruangan" class="form-control @error('lokasi_ruangan') is-invalid @enderror" value="{{ old('lokasi_ruangan', $pengajuan->lokasi_ruangan) }}" placeholder="Contoh: Poli Anak Lt. 2, Ruang Rawat Inap Melati, IGD" required>
                            <datalist id="lokasiList">
                                @foreach ($lokasiSuggestions as $lok)
                                    <option value="{{ $lok }}"></option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label fw-semibold small">Keterangan Kebutuhan / Kronologi Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Jelaskan alasan permintaan atau detail kerusakan barang secara singkat..." required>{{ old('keterangan', $pengajuan->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('pengajuan.index') }}" class="btn btn-light border rounded-3 px-4 py-2">Batal</a>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4 py-2 shadow-sm">
                            <i class="bi bi-send-fill me-1"></i>
                            {{ $isEdit ? 'Simpan Perubahan' : 'Kirim Pengajuan ke Admin RT' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const barangSelect = document.getElementById('barang_id');
        const namaInput = document.getElementById('nama_barang');
        const satuanInput = document.getElementById('satuan');
        const lokasiInput = document.getElementById('lokasi_ruangan');
        const stokHint = document.getElementById('barangStokHint');

        barangSelect?.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.value) {
                namaInput.value = opt.dataset.nama || '';
                satuanInput.value = opt.dataset.satuan || 'Unit';
                if (!lokasiInput.value.trim() && opt.dataset.lokasi) {
                    lokasiInput.value = opt.dataset.lokasi;
                }
                stokHint.innerHTML = `<i class="bi bi-info-circle-fill text-primary me-1"></i>Stok inventaris saat ini: <strong>${opt.dataset.stok} ${opt.dataset.satuan}</strong> (Lokasi: ${opt.dataset.lokasi}).`;
            } else {
                stokHint.textContent = 'Ketik nama barang secara manual pada kolom di bawah.';
            }
        });

        const mainInput = document.getElementById('fotoMainInput');
        const cameraInput = document.getElementById('fotoCameraInput');
        const hapusInput = document.getElementById('hapusFotoInput');
        const dropzone = document.getElementById('photoDropzone');
        const previewWrapper = document.getElementById('previewWrapper');
        const previewImg = document.getElementById('photoPreview');
        const photoMeta = document.getElementById('photoMeta');
        const emptyState = document.getElementById('emptyPhotoState');
        const btnRemove = document.getElementById('btnRemovePhoto');

        function renderPreview(file) {
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                photoMeta.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
                previewWrapper.classList.remove('d-none');
                emptyState.classList.add('d-none');
                btnRemove.classList.remove('d-none');
                dropzone.classList.add('has-photo');
                hapusInput.value = '0';
            };
            reader.readAsDataURL(file);
        }

        document.getElementById('btnOpenCamera')?.addEventListener('click', () => cameraInput?.click());
        document.getElementById('btnOpenGallery')?.addEventListener('click', () => mainInput?.click());

        mainInput?.addEventListener('change', function () {
            if (this.files?.[0]) renderPreview(this.files[0]);
        });

        cameraInput?.addEventListener('change', function () {
            if (this.files?.[0]) {
                const dt = new DataTransfer();
                dt.items.add(this.files[0]);
                mainInput.files = dt.files;
                renderPreview(this.files[0]);
            }
        });

        btnRemove?.addEventListener('click', function () {
            mainInput.value = '';
            cameraInput.value = '';
            hapusInput.value = '1';
            previewImg.src = '';
            previewWrapper.classList.add('d-none');
            emptyState.classList.remove('d-none');
            btnRemove.classList.add('d-none');
            dropzone.classList.remove('has-photo');
        });
    })();
</script>
@endpush
