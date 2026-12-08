@extends('layouts.app')

@section('title', 'Beranda Petugas Ruangan')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    {{-- Notifikasi Otomatis jika ada Pembaruan Status Pengajuan yang Belum Dibaca --}}
    @if ($unreadUpdates->isNotEmpty())
        <div class="card-simrt p-3 mb-4 border-start border-4 border-info" style="background: rgba(14, 159, 142, 0.07);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="fw-bold small text-primary">
                    <i class="bi bi-bell-fill me-1"></i> {{ $unreadUpdates->count() }} Pembaruan Status Pengajuan dari Admin RT
                </div>
                <form action="{{ route('pengajuan.mark-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-3 py-0 px-2" style="font-size: 0.74rem;">
                        Tandai Sudah Dibaca
                    </button>
                </form>
            </div>
            <div class="d-flex flex-column gap-2">
                @foreach ($unreadUpdates as $upd)
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-2 px-3 rounded-3 bg-white border small">
                        <div>
                            <span class="badge bg-light text-dark border font-monospace me-1">{{ $upd->kode_tiket }}</span>
                            <strong>{{ $upd->nama_barang }}</strong> sekarang berstatus
                            <span class="badge rounded-pill {{ $upd->status_badge_class }}">{{ $upd->status }}</span>
                            @if ($upd->catatan_admin)
                                <div class="text-muted mt-1" style="font-size: 0.76rem;"><i class="bi bi-chat-left-text me-1"></i>Catatan Admin: "{{ \Illuminate\Support\Str::limit($upd->catatan_admin, 90) }}"</div>
                            @endif
                        </div>
                        <a href="{{ route('pengajuan.show', $upd) }}" class="btn btn-sm btn-outline-primary rounded-3 flex-shrink-0">Lihat Detail</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Banner Utama Petugas Ruangan (1 Tombol CTA Menonjol) --}}
    <div class="card-simrt p-3 p-md-4 mb-4 border-0" style="background: linear-gradient(135deg, #1e56a8 0%, #2f6fc4 60%, #0e9f8e 100%); color: #ffffff;">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(255,255,255,0.16); font-size: 0.78rem;">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>{{ $user->role_label }}</span>
                    @if ($user->jabatan)
                        <span>• {{ $user->jabatan }}</span>
                    @endif
                </div>
                <h1 class="h3 fw-bold mb-1">{{ $sapaan }}, {{ $user->name }}!</h1>
                <p class="mb-0 opacity-90 small">
                    Ajukan permintaan barang baru atau laporkan kerusakan barang di ruangan Anda langsung ke Bagian Rumah Tangga dengan foto bukti.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-lg-end">
                <a href="{{ route('pengajuan.create') }}" class="btn btn-warning btn-lg fw-bold text-dark rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-send-plus-fill fs-5"></i>
                    <span>+ Buat Pengajuan</span>
                </a>
                <a href="{{ route('pengajuan.create', ['jenis' => 'Aduan Barang Rusak']) }}" class="btn btn-outline-light btn-sm rounded-3 d-flex align-items-center justify-content-center gap-1">
                    <i class="bi bi-tools"></i>
                    <span>Lapor Barang Rusak</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Panduan Alur 3 Langkah untuk Petugas Baru --}}
    <div class="card-simrt p-3 mb-4">
        <div class="fw-bold small mb-2"><i class="bi bi-signpost-split-fill text-primary me-1"></i> Alur Pengajuan Singkat</div>
        <div class="row g-2 text-center small">
            <div class="col-12 col-md-4">
                <div class="p-2 rounded-3 border bg-light h-100">
                    <span class="badge bg-primary rounded-circle me-1">1</span> <strong>Buat Pengajuan</strong>
                    <div class="text-muted" style="font-size: 0.74rem;">Pilih jenis, isi barang &amp; ruangan, lampirkan foto.</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-2 rounded-3 border bg-light h-100">
                    <span class="badge bg-warning text-dark rounded-circle me-1">2</span> <strong>Admin RT Meninjau</strong>
                    <div class="text-muted" style="font-size: 0.74rem;">Status berubah jadi Disetujui / Ditolak + catatan.</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-2 rounded-3 border bg-light h-100">
                    <span class="badge bg-success rounded-circle me-1">3</span> <strong>Konfirmasi Diterima</strong>
                    <div class="text-muted" style="font-size: 0.74rem;">Klik Diterima saat barang sudah sampai → Selesai.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4 Kartu Status Pengajuan Saya --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('pengajuan.index', ['status' => 'Menunggu']) }}" class="card-simrt stat-card p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split"></i></span>
                    <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>
                </div>
                <div class="h2 fw-bold text-warning-emphasis mb-0">{{ $stats['menunggu'] }}</div>
                <div class="small text-muted">Menunggu ditinjau Admin RT</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('pengajuan.index', ['status' => 'Disetujui']) }}" class="card-simrt stat-card p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-check-circle-fill"></i></span>
                    <span class="badge bg-primary-subtle text-primary">Disetujui</span>
                </div>
                <div class="h2 fw-bold text-primary mb-0">{{ $stats['disetujui'] }}</div>
                <div class="small text-muted">Siap diambil / konfirmasi diterima</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('pengajuan.index', ['status' => 'Selesai']) }}" class="card-simrt stat-card p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-patch-check-fill"></i></span>
                    <span class="badge bg-success-subtle text-success">Selesai</span>
                </div>
                <div class="h2 fw-bold text-success mb-0">{{ $stats['selesai'] }}</div>
                <div class="small text-muted">Serah terima / perbaikan tuntas</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('pengajuan.index', ['status' => 'Ditolak']) }}" class="card-simrt stat-card p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-icon bg-danger-subtle text-danger"><i class="bi bi-x-circle-fill"></i></span>
                    <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                </div>
                <div class="h2 fw-bold text-danger mb-0">{{ $stats['ditolak'] }}</div>
                <div class="small text-muted">Tidak disetujui (lihat catatan)</div>
            </a>
        </div>
    </div>

    {{-- DataTables Riwayat & Status Pengajuan Saya --}}
    <div class="card-simrt overflow-hidden">
        <div class="p-3 px-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-check text-primary me-1"></i> Riwayat &amp; Status Pengajuan Saya</h2>
                <small class="text-muted">Edit/hapus pengajuan yang masih Menunggu, atau klik Diterima saat sudah Disetujui</small>
            </div>
            <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-simrt btn-sm rounded-3">Filter Lengkap</a>
        </div>

        <div class="table-responsive">
            <table id="berandaPengajuanTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="text-center ps-3" style="width: 44px;">No</th>
                        <th>Tiket &amp; Tanggal</th>
                        <th>Jenis &amp; Barang</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Catatan Admin RT</th>
                        <th class="text-end pe-3" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuanSaya as $idx => $p)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-semibold">{{ $idx + 1 }}</td>
                            <td data-order="{{ $p->tanggal_pengajuan?->format('Y-m-d') ?? '' }}">
                                <span class="badge bg-light text-dark border font-monospace">{{ $p->kode_tiket }}</span>
                                <div class="small text-muted mt-1">{{ $p->tanggal_pengajuan?->translatedFormat('d M Y') }}</div>
                            </td>
                            <td>
                                <span class="badge rounded-pill mb-1 {{ $p->jenis_badge_class }}" style="font-size: 0.68rem;">{{ $p->jenis_pengajuan }}</span>
                                <div class="fw-bold text-dark">{{ $p->nama_barang }}</div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $p->lokasi_ruangan }}</small>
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
                            <td class="small text-muted" style="max-width: 220px;">
                                {{ $p->catatan_admin ? \Illuminate\Support\Str::limit($p->catatan_admin, 70) : '-' }}
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('pengajuan.show', $p) }}" class="btn btn-light border btn-sm rounded-3" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if ($p->isEditableByOwner())
                                    <a href="{{ route('pengajuan.edit', $p) }}" class="btn btn-light border btn-sm rounded-3 text-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pengajuan.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                            data-title="Batalkan & Hapus {{ $p->kode_tiket }}?"
                                            data-text="Pengajuan ini akan dihapus permanen."
                                            title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif

                                @if ($p->canBeConfirmedByOwner())
                                    <form action="{{ route('pengajuan.confirm', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="button" class="btn btn-success btn-sm rounded-3 fw-semibold btn-confirm-received" data-kode="{{ $p->kode_tiket }}">
                                            <i class="bi bi-check2-all me-1"></i>Diterima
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
        const dt = new DataTable('#berandaPengajuanTable', {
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
                searchPlaceholder: 'Cari tiket, barang, status...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ pengajuan',
                infoEmpty: 'Belum ada pengajuan',
                zeroRecords: 'Tidak ada pengajuan yang cocok.',
                emptyTable: 'Belum ada pengajuan. Klik "+ Buat Pengajuan" untuk memulai.',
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

        const wrapper = document.querySelector('#berandaPengajuanTable_wrapper');
        if (wrapper) {
            const rows = wrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }
    });
</script>
@endpush
