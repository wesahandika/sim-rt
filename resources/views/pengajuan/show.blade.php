@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $pengajuan->kode_tiket)

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $backRoute = $isAdmin ? route('pengajuan.admin.index') : route('pengajuan.index');
        $backLabel = $isAdmin ? 'Kembali ke Pengajuan Masuk' : 'Kembali ke Riwayat Pengajuan';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ $backRoute }}" class="btn-back-simrt mb-2">
                <i class="bi bi-arrow-left"></i>
                <span>{{ $backLabel }}</span>
            </a>
            <div class="d-flex align-items-center gap-2 flex-wrap mt-1">
                <h1 class="h4 fw-bold mb-0">{{ $pengajuan->kode_tiket }}</h1>
                <span class="badge rounded-pill px-3 py-2 {{ $pengajuan->status_badge_class }}">
                    <i class="bi {{ $pengajuan->status_icon }} me-1"></i>{{ $pengajuan->status }}
                </span>
                <span class="badge rounded-pill px-3 py-2 {{ $pengajuan->jenis_badge_class }}">
                    {{ $pengajuan->jenis_pengajuan }}
                </span>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
            <div class="fw-bold small mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Tindakan tidak dapat diproses:</div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- Kiri: Detail Tiket, Foto Bukti & Timeline --}}
        <div class="col-lg-7">
            <div class="card-simrt p-3 p-md-4 mb-4">
                <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">
                    <i class="bi bi-file-earmark-text-fill text-primary me-1"></i> Informasi Pengajuan
                </h2>

                <dl class="row g-2 mb-0 small">
                    <dt class="col-sm-4 text-muted">Pemohon</dt>
                    <dd class="col-sm-8 fw-semibold">
                        <span class="d-inline-flex align-items-center gap-2">
                            @if ($pengajuan->pemohon)
                                @include('layouts.partials.avatar', ['u' => $pengajuan->pemohon, 'size' => 28])
                            @endif
                            <span>
                                {{ $pengajuan->pemohon?->name ?? '-' }}
                                @if ($pengajuan->pemohon?->jabatan)
                                    <span class="text-muted fw-normal">({{ $pengajuan->pemohon->jabatan }})</span>
                                @endif
                            </span>
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Ruangan / Unit</dt>
                    <dd class="col-sm-8 fw-semibold"><i class="bi bi-geo-alt text-muted me-1"></i>{{ $pengajuan->lokasi_ruangan }}</dd>

                    <dt class="col-sm-4 text-muted">Nama Barang</dt>
                    <dd class="col-sm-8 fw-bold text-dark fs-6">{{ $pengajuan->nama_barang }}</dd>

                    <dt class="col-sm-4 text-muted">Jumlah Diajukan</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $pengajuan->jumlah }} {{ $pengajuan->satuan }}</dd>

                    @if ($pengajuan->jumlah_disetujui !== null)
                        <dt class="col-sm-4 text-muted">Jumlah Disetujui</dt>
                        <dd class="col-sm-8 fw-bold text-success">{{ $pengajuan->jumlah_disetujui }} {{ $pengajuan->satuan }}</dd>
                    @endif

                    <dt class="col-sm-4 text-muted">Tanggal Pengajuan</dt>
                    <dd class="col-sm-8">{{ $pengajuan->tanggal_pengajuan?->translatedFormat('d F Y') }}</dd>

                    <dt class="col-sm-4 text-muted">Keterangan Pemohon</dt>
                    <dd class="col-sm-8">
                        <div class="p-2 px-3 rounded-3 bg-light border">{{ $pengajuan->keterangan }}</div>
                    </dd>
                </dl>

                @if ($pengajuan->barang)
                    <div class="mt-3 p-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small">
                            <div class="text-muted" style="font-size: 0.72rem;">TERHUBUNG DENGAN INVENTARIS RT</div>
                            <div class="fw-bold text-dark">
                                [{{ $pengajuan->barang->kode_barang }}] {{ $pengajuan->barang->nama_barang }}
                            </div>
                            <div>
                                Stok terkini: <strong>{{ $pengajuan->barang->jumlah }} {{ $pengajuan->barang->satuan }}</strong>
                                • Kondisi: <span class="badge rounded-pill {{ $pengajuan->barang->kondisi_badge_class }}">{{ $pengajuan->barang->kondisi }}</span>
                            </div>
                        </div>
                        @if ($isAdmin)
                            <a href="{{ route('barang.show', $pengajuan->barang) }}" class="btn btn-outline-secondary btn-sm rounded-3">Lihat Inventaris</a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Foto Bukti --}}
            <div class="card-simrt p-3 p-md-4 mb-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-image-fill text-success me-1"></i> Foto Bukti</h2>
                @if ($pengajuan->foto_bukti_url)
                    <div class="text-center bg-light rounded-3 p-2 border">
                        <a href="{{ $pengajuan->foto_bukti_url }}" target="_blank">
                            <img src="{{ $pengajuan->foto_bukti_url }}" alt="Foto Bukti" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                        </a>
                        <div class="mt-2">
                            <a href="{{ $pengajuan->foto_bukti_url }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill">
                                <i class="bi bi-arrows-fullscreen me-1"></i> Buka Foto Ukuran Penuh
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-4 text-muted bg-light rounded-3 border small">
                        <i class="bi bi-image fs-2 d-block opacity-50 mb-1"></i> Tidak ada foto bukti yang dilampirkan.
                    </div>
                @endif
            </div>

            {{-- Riwayat / Timeline Tiket --}}
            <div class="card-simrt p-3 p-md-4">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-clock-history text-info me-1"></i> Riwayat Proses Tiket</h2>
                <ul class="list-unstyled mb-0 small d-flex flex-column gap-2">
                    <li class="d-flex gap-2">
                        <i class="bi bi-circle-fill text-primary mt-1" style="font-size: 0.55rem;"></i>
                        <div>
                            <strong>Tiket Diajukan</strong> oleh {{ $pengajuan->pemohon?->name ?? '-' }}
                            <div class="text-muted">{{ $pengajuan->created_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                        </div>
                    </li>
                    @if ($pengajuan->processed_at)
                        <li class="d-flex gap-2">
                            <i class="bi bi-circle-fill {{ $pengajuan->status === 'Ditolak' ? 'text-danger' : 'text-success' }} mt-1" style="font-size: 0.55rem;"></i>
                            <div>
                                <strong>Status: {{ $pengajuan->status === 'Ditolak' ? 'Ditolak' : 'Disetujui' }}</strong> oleh {{ $pengajuan->pemroses?->name ?? 'Admin RT' }}
                                <div class="text-muted">{{ $pengajuan->processed_at->translatedFormat('d M Y, H:i') }} WIB</div>
                            </div>
                        </li>
                    @endif
                    @if ($pengajuan->confirmed_at)
                        <li class="d-flex gap-2">
                            <i class="bi bi-patch-check-fill text-success mt-1"></i>
                            <div>
                                <strong>Selesai / Serah Terima Dikonfirmasi</strong>
                                <div class="text-muted">{{ $pengajuan->confirmed_at->translatedFormat('d M Y, H:i') }} WIB</div>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Kanan: Panel Aksi Approval Admin RT ATAU Panel Status Pemohon --}}
        <div class="col-lg-5">
            @if ($pengajuan->catatan_admin)
                <div class="card-simrt p-3 p-md-4 mb-4 border-start border-4 {{ $pengajuan->status === 'Ditolak' ? 'border-danger' : 'border-success' }}">
                    <div class="small fw-bold text-uppercase text-muted mb-1">
                        <i class="bi bi-chat-square-quote-fill me-1"></i> Catatan Admin Bagian RT
                    </div>
                    <p class="mb-1 small fw-medium">{{ $pengajuan->catatan_admin }}</p>
                    @if ($pengajuan->pemroses)
                        <small class="text-muted">— {{ $pengajuan->pemroses->name }}</small>
                    @endif
                </div>
            @endif

            @if ($isAdmin)
                @if ($pengajuan->status === \App\Models\Pengajuan::STATUS_MENUNGGU)
                    {{-- Form 1: Setujui Pengajuan --}}
                    <div class="card-simrt p-3 p-md-4 mb-3 border-top border-4 border-success">
                        <h2 class="h6 fw-bold text-success mb-2"><i class="bi bi-check-circle-fill me-1"></i> Setujui Pengajuan</h2>

                        @if ($pengajuan->barang)
                            <div class="alert alert-info border-0 rounded-3 small py-2 px-3 mb-3">
                                @if ($pengajuan->jenis_pengajuan === \App\Models\Pengajuan::JENIS_PERMINTAAN)
                                    <i class="bi bi-magic me-1"></i> <strong>Otomatisasi Stok:</strong> Stok <em>{{ $pengajuan->barang->nama_barang }}</em> (saat ini <strong>{{ $pengajuan->barang->jumlah }} {{ $pengajuan->barang->satuan }}</strong>) akan otomatis berkurang sesuai jumlah disetujui.
                                @else
                                    <i class="bi bi-magic me-1"></i> <strong>Otomatisasi Kondisi:</strong> Kondisi <em>{{ $pengajuan->barang->nama_barang }}</em> di inventaris akan otomatis diubah menjadi <strong>Perlu Perbaikan</strong>.
                                @endif
                            </div>
                        @endif

                        <form action="{{ route('pengajuan.approve', $pengajuan) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="jumlah_disetujui" class="form-label small fw-semibold">Jumlah Disetujui ({{ $pengajuan->satuan }}) <span class="text-danger">*</span></label>
                                <input type="number" min="1"
                                    @if ($pengajuan->barang && $pengajuan->jenis_pengajuan === \App\Models\Pengajuan::JENIS_PERMINTAAN)
                                        max="{{ max(1, $pengajuan->barang->jumlah) }}"
                                    @endif
                                    id="jumlah_disetujui" name="jumlah_disetujui" class="form-control" value="{{ old('jumlah_disetujui', $pengajuan->jumlah) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="catatan_approve" class="form-label small fw-semibold">Catatan Admin RT (Opsional)</label>
                                <textarea id="catatan_approve" name="catatan_admin" rows="2" class="form-control" placeholder="Misal: Barang dapat diambil di Gudang RT Lt. 1 atau teknisi segera meluncur...">{{ old('catatan_admin') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 rounded-3 fw-bold py-2">
                                <i class="bi bi-check2-circle me-1"></i> Setujui Pengajuan
                            </button>
                        </form>
                    </div>

                    {{-- Form 2: Tolak Pengajuan --}}
                    <div class="card-simrt p-3 p-md-4 border-top border-4 border-danger">
                        <h2 class="h6 fw-bold text-danger mb-2"><i class="bi bi-x-circle-fill me-1"></i> Tolak Pengajuan</h2>
                        <form action="{{ route('pengajuan.reject', $pengajuan) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="catatan_reject" class="form-label small fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea id="catatan_reject" name="catatan_admin" rows="2" class="form-control" placeholder="Wajib diisi alasan penolakan agar jelas bagi ruangan pemohon..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-bold py-2">
                                <i class="bi bi-x-octagon me-1"></i> Tolak Pengajuan
                            </button>
                        </form>
                    </div>
                @elseif ($pengajuan->status === \App\Models\Pengajuan::STATUS_DISETUJUI)
                    {{-- Form 3: Tandai Selesai --}}
                    <div class="card-simrt p-3 p-md-4 border-top border-4 border-primary">
                        <h2 class="h6 fw-bold text-primary mb-2"><i class="bi bi-patch-check-fill me-1"></i> Selesaikan Tiket</h2>
                        <p class="small text-muted mb-3">Tandai serah terima barang atau perbaikan telah tuntas (Petugas pemohon juga dapat menekan tombol Konfirmasi Diterima).</p>
                        <form action="{{ route('pengajuan.complete', $pengajuan) }}" method="POST">
                            @csrf
                            @if ($pengajuan->jenis_pengajuan === \App\Models\Pengajuan::JENIS_ADUAN && $pengajuan->barang)
                                <div class="mb-3 p-2.5 rounded-3 border bg-light">
                                    <label for="kondisi_barang_akhir" class="form-label small fw-bold mb-1">
                                        <i class="bi bi-wrench-adjustable-circle text-success me-1"></i> Kondisi Barang Setelah Perbaikan
                                    </label>
                                    <select id="kondisi_barang_akhir" name="kondisi_barang_akhir" class="form-select form-select-sm">
                                        <option value="Baik" selected>Baik — Perbaikan berhasil &amp; layak pakai kembali</option>
                                        <option value="Perlu Perbaikan">Perlu Perbaikan — Masih butuh tindak lanjut</option>
                                        <option value="Rusak">Rusak — Tidak dapat diperbaiki / usul ganti</option>
                                    </select>
                                    <div class="form-text" style="font-size: 0.73rem;">Otomatis memperbarui status kondisi <strong>{{ $pengajuan->barang->nama_barang }}</strong> di Master Inventaris.</div>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label for="catatan_selesai" class="form-label small fw-semibold">Catatan Penyelesaian (Opsional)</label>
                                <textarea id="catatan_selesai" name="catatan_admin" rows="2" class="form-control" placeholder="Misal: Barang telah diserahkan atau AC sudah selesai diservis & dingin kembali..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-simrt w-100 rounded-3 fw-bold py-2">
                                <i class="bi bi-patch-check me-1"></i> Tandai Selesai
                            </button>
                        </form>
                    </div>
                @else
                    <div class="card-simrt p-4 text-center text-muted small">
                        <i class="bi {{ $pengajuan->status_icon }} fs-1 d-block mb-2"></i>
                        Tiket ini sudah berstatus <strong>{{ $pengajuan->status }}</strong> dan tidak memerlukan tindakan lanjutan.
                    </div>
                @endif
            @else
                {{-- Sisi Petugas Pemohon --}}
                <div class="card-simrt p-3 p-md-4">
                    <h2 class="h6 fw-bold mb-2">Tindakan Pemohon</h2>
                    @if ($pengajuan->canBeConfirmedByOwner())
                        <p class="small text-muted mb-3">Pengajuan Anda sudah <strong>Disetujui</strong> oleh Admin RT. Jika barang sudah diterima atau perbaikan sudah tuntas, klik tombol di bawah:</p>
                        <form action="{{ route('pengajuan.confirm', $pengajuan) }}" method="POST">
                            @csrf
                            <button type="button" class="btn btn-success w-100 rounded-3 fw-bold py-2 btn-confirm-received" data-kode="{{ $pengajuan->kode_tiket }}">
                                <i class="bi bi-check2-all me-1"></i> Konfirmasi Diterima / Selesai
                            </button>
                        </form>
                    @elseif ($pengajuan->isEditableByOwner())
                        <p class="small text-muted mb-3">Pengajuan masih menunggu peninjauan Admin RT. Anda masih dapat mengedit atau membatalkannya.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('pengajuan.edit', $pengajuan) }}" class="btn btn-outline-primary rounded-3 fw-semibold">
                                <i class="bi bi-pencil-square me-1"></i> Edit Pengajuan
                            </a>
                            <form action="{{ route('pengajuan.destroy', $pengajuan) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-outline-danger w-100 rounded-3 fw-semibold btn-confirm-delete"
                                    data-title="Batalkan & Hapus {{ $pengajuan->kode_tiket }}?"
                                    data-text="Pengajuan ini akan dihapus permanen.">
                                    <i class="bi bi-trash3 me-1"></i> Batalkan / Hapus Pengajuan
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="small text-muted mb-0">Tiket ini sudah berstatus <strong>{{ $pengajuan->status }}</strong>.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
