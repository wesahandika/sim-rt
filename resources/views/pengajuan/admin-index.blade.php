@extends('layouts.app')

@section('title', 'Pengajuan Masuk')

@push('styles')
<style>
    .status-filter-card {
        transition: all 0.16s ease;
        border: 1.5px solid var(--simrt-border);
    }
    .status-filter-card.is-active-warning {
        border-color: #d97706 !important;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.16);
        background: rgba(217, 119, 6, 0.05);
    }
    .status-filter-card.is-active-primary {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        background: rgba(37, 99, 235, 0.05);
    }
    .status-filter-card.is-active-success {
        border-color: #16a34a !important;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16);
        background: rgba(22, 163, 74, 0.05);
    }
    .status-filter-card.is-active-danger {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.16);
        background: rgba(220, 38, 38, 0.05);
    }
</style>
@endpush

@section('content')
    @php
        $currentUser = auth()->user();
        $totalSemuaTiket = array_sum($ringkasan);
        $hasActiveFilter = filled($status) || filled($jenis) || filled($dari) || filled($sampai);
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Pengajuan Masuk Ruangan</h1>
            <p class="text-muted small mb-0">Tinjau permintaan barang baru &amp; aduan kerusakan dari seluruh ruangan RS ({{ $totalSemuaTiket }} total tiket).</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pengajuan.export.excel', request()->only(['status', 'jenis', 'dari', 'sampai'])) }}" class="btn btn-success rounded-3 fw-semibold shadow-sm">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('pengajuan.export.csv', request()->only(['status', 'jenis', 'dari', 'sampai'])) }}" class="btn btn-outline-secondary rounded-3 fw-semibold">
                <i class="bi bi-filetype-csv me-1"></i> Ekspor CSV
            </a>
        </div>
    </div>

    {{-- Panduan Singkat Arti Status & Otomatisasi Inventaris --}}
    <div class="card-simrt p-2.5 px-3 mb-3 small">
        <div class="d-flex flex-wrap align-items-center gap-2 text-muted" style="font-size: 0.79rem;">
            <span class="fw-bold text-dark"><i class="bi bi-info-circle-fill text-primary me-1"></i>Panduan Alur:</span>
            <span><strong class="text-warning-emphasis">Menunggu</strong> = klik <em>Tinjau</em> untuk proses</span>
            <span>•</span>
            <span><strong class="text-primary">Disetujui</strong> = stok otomatis berkurang / barang rusak jadi <em>Perlu Perbaikan</em></span>
            <span>•</span>
            <span><strong class="text-success">Selesai</strong> = barang diterima / perbaikan tuntas (kondisi kembali <em>Baik</em>)</span>
        </div>
    </div>

    {{-- 4 Kartu Status Ringkas (Klik untuk Filter, Klik lagi Kartu Aktif untuk Tampilkan Semua) --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <a href="{{ $status === 'Menunggu' ? route('pengajuan.admin.index') : route('pengajuan.admin.index', ['status' => 'Menunggu']) }}"
               class="card-simrt stat-card status-filter-card p-3 d-block {{ $status === 'Menunggu' ? 'is-active-warning' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-semibold text-muted">Menunggu Tindakan</span>
                    @if ($status === 'Menunggu')
                        <span class="badge bg-warning text-dark">Filter Aktif</span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split"></i></span>
                    @endif
                </div>
                <div class="h3 fw-bold text-warning-emphasis mt-1 mb-0">{{ $ringkasan['menunggu'] }}</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ $status === 'Disetujui' ? route('pengajuan.admin.index') : route('pengajuan.admin.index', ['status' => 'Disetujui']) }}"
               class="card-simrt stat-card status-filter-card p-3 d-block {{ $status === 'Disetujui' ? 'is-active-primary' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-semibold text-muted">Disetujui (Proses)</span>
                    @if ($status === 'Disetujui')
                        <span class="badge bg-primary">Filter Aktif</span>
                    @else
                        <span class="badge bg-primary-subtle text-primary"><i class="bi bi-check-circle-fill"></i></span>
                    @endif
                </div>
                <div class="h3 fw-bold text-primary mt-1 mb-0">{{ $ringkasan['disetujui'] }}</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ $status === 'Selesai' ? route('pengajuan.admin.index') : route('pengajuan.admin.index', ['status' => 'Selesai']) }}"
               class="card-simrt stat-card status-filter-card p-3 d-block {{ $status === 'Selesai' ? 'is-active-success' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-semibold text-muted">Selesai</span>
                    @if ($status === 'Selesai')
                        <span class="badge bg-success">Filter Aktif</span>
                    @else
                        <span class="badge bg-success-subtle text-success"><i class="bi bi-patch-check-fill"></i></span>
                    @endif
                </div>
                <div class="h3 fw-bold text-success mt-1 mb-0">{{ $ringkasan['selesai'] }}</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ $status === 'Ditolak' ? route('pengajuan.admin.index') : route('pengajuan.admin.index', ['status' => 'Ditolak']) }}"
               class="card-simrt stat-card status-filter-card p-3 d-block {{ $status === 'Ditolak' ? 'is-active-danger' : '' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small fw-semibold text-muted">Ditolak</span>
                    @if ($status === 'Ditolak')
                        <span class="badge bg-danger">Filter Aktif</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger"><i class="bi bi-x-circle-fill"></i></span>
                    @endif
                </div>
                <div class="h3 fw-bold text-danger mt-1 mb-0">{{ $ringkasan['ditolak'] }}</div>
            </a>
        </div>
    </div>

    {{-- Bar Filter Status, Jenis & Tanggal (Sinkron ke Ekspor CSV & Excel) --}}
    <div class="card-simrt p-3 mb-3">
        <form action="{{ route('pengajuan.admin.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Pengajuan::STATUS_LIST as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Jenis Pengajuan</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach (\App\Models\Pengajuan::JENIS_LIST as $jn)
                        <option value="{{ $jn }}" @selected($jenis === $jn)>{{ $jn }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-simrt btn-sm rounded-3 flex-grow-1">Terapkan</button>
                <a href="{{ route('pengajuan.admin.index') }}" class="btn btn-light border btn-sm rounded-3" title="Reset Semua Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Banner Pemberitahuan Jika Ada Filter Aktif (Mencegah salah kira data hilang) --}}
    @if ($hasActiveFilter)
        <div class="alert alert-info border-0 rounded-3 shadow-sm py-2 px-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div>
                <i class="bi bi-funnel-fill me-1"></i>
                Menampilkan <strong>{{ $pengajuans->count() }}</strong> dari total <strong>{{ $totalSemuaTiket }}</strong> tiket
                — Filter aktif:
                @if (filled($status))
                    <span class="badge bg-white text-dark border ms-1">Status: {{ $status }}</span>
                @endif
                @if (filled($jenis))
                    <span class="badge bg-white text-dark border ms-1">Jenis: {{ $jenis }}</span>
                @endif
                @if (filled($dari) || filled($sampai))
                    <span class="badge bg-white text-dark border ms-1">Tanggal: {{ $dari ?: 'Awal' }} s/d {{ $sampai ?: 'Sekarang' }}</span>
                @endif
            </div>
            <a href="{{ route('pengajuan.admin.index') }}" class="btn btn-sm btn-primary rounded-3 fw-semibold py-1 px-2">
                <i class="bi bi-x-circle me-1"></i> Tampilkan Semua ({{ $totalSemuaTiket }})
            </a>
        </div>
    @endif

    <div class="card-simrt overflow-hidden">
        <div class="table-responsive">
            <table id="pengajuanAdminTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="text-center ps-3" style="width: 44px;">No</th>
                        <th>Tiket &amp; Tgl</th>
                        <th>Pemohon &amp; Ruangan</th>
                        <th>Jenis &amp; Barang</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-end pe-3" style="width: 145px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuans as $idx => $p)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-semibold">{{ $idx + 1 }}</td>
                            <td data-order="{{ $p->tanggal_pengajuan?->format('Y-m-d') ?? '' }}">
                                <span class="badge bg-light text-dark border font-monospace">{{ $p->kode_tiket }}</span>
                                <div class="small text-muted mt-1">{{ $p->tanggal_pengajuan?->translatedFormat('d M Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ $p->pemohon?->name ?? '-' }}</div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $p->lokasi_ruangan }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill mb-1 {{ $p->jenis_badge_class }}" style="font-size: 0.68rem;">{{ $p->jenis_pengajuan }}</span>
                                <div class="fw-semibold text-dark small">{{ $p->nama_barang }}</div>
                                @if ($p->barang)
                                    <span class="badge bg-light text-secondary border" style="font-size: 0.65rem;">Inventaris: {{ $p->barang->kode_barang }} (Stok: {{ $p->barang->jumlah }})</span>
                                @endif
                            </td>
                            <td class="small text-nowrap">
                                <strong>{{ $p->jumlah }} {{ $p->satuan }}</strong>
                                @if ($p->jumlah_disetujui !== null)
                                    <div class="text-success" style="font-size: 0.74rem;">ACC: {{ $p->jumlah_disetujui }} {{ $p->satuan }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $p->status_badge_class }}">
                                    <i class="bi {{ $p->status_icon }} me-1"></i>{{ $p->status }}
                                </span>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('pengajuan.show', $p) }}" class="btn {{ $p->status === 'Menunggu' ? 'btn-simrt' : 'btn-outline-primary' }} btn-sm rounded-3 fw-semibold">
                                    <i class="bi {{ $p->status === 'Menunggu' ? 'bi-clipboard-check' : 'bi-eye' }} me-1"></i>{{ $p->status === 'Menunggu' ? 'Tinjau' : 'Detail' }}
                                </a>
                                @if ($p->canBeDeletedBy($currentUser))
                                    <form action="{{ route('pengajuan.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                            data-title="Hapus tiket {{ $p->kode_tiket }}?"
                                            data-text="Riwayat tiket ini akan dihapus permanen."
                                            title="Hapus Tiket">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="btn btn-light border btn-sm rounded-3 text-muted disabled opacity-50" title="Arsip tiket yang sudah Disetujui/Selesai dilindungi">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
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
        const dt = new DataTable('#pengajuanAdminTable', {
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                ['10 Data', '25 Data', '50 Data', '100 Data', 'Semua Data']
            ],
            order: [],
            columnDefs: [{ orderable: false, searchable: false, targets: [0, 6] }],
            layout: {
                topStart: 'pageLength',
                topEnd: 'search',
                bottomStart: 'info',
                bottomEnd: { paging: { firstLast: false } }
            },
            language: {
                lengthMenu: 'Tampilkan _MENU_ entri',
                search: 'Pencarian Cepat:',
                searchPlaceholder: 'Cari tiket, pemohon, ruangan, barang...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ tiket',
                infoEmpty: 'Tidak ada pengajuan masuk pada filter ini',
                zeroRecords: 'Tidak ada tiket yang cocok.',
                emptyTable: 'Tidak ada tiket pada filter yang dipilih. Klik "Tampilkan Semua" untuk mereset filter.',
                paginate: { next: 'Berikutnya', previous: 'Sebelumnya' }
            }
        });

        dt.on('order.dt search.dt draw.dt', function () {
            const info = dt.page.info();
            let i = info.start + 1;
            dt.cells(null, 0, { search: 'applied', order: 'applied', page: 'current' }).every(function () {
                this.data(i++);
            });
        });

        const wrapper = document.querySelector('#pengajuanAdminTable_wrapper');
        if (wrapper) {
            const rows = wrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }
    });
</script>
@endpush
