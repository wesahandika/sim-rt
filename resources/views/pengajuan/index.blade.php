@extends('layouts.app')

@section('title', 'Riwayat & Status Pengajuan Saya')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Riwayat &amp; Status Pengajuan Saya</h1>
            <p class="text-muted small mb-0">Pantau proses persetujuan Admin RT, baca catatan balasan, atau konfirmasi penerimaan barang.</p>
        </div>
        <a href="{{ route('pengajuan.create') }}" class="btn btn-simrt rounded-3 px-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Buat Pengajuan Baru
        </a>
    </div>

    <div class="card-simrt p-3 mb-4">
        <form action="{{ route('pengajuan.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Pengajuan::STATUS_LIST as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Jenis Pengajuan</label>
                <select name="jenis" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach (\App\Models\Pengajuan::JENIS_LIST as $jn)
                        <option value="{{ $jn }}" @selected($jenis === $jn)>{{ $jn }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex justify-content-md-end">
                @if (filled($status) || filled($jenis))
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-light border btn-sm rounded-3 px-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-simrt overflow-hidden">
        <div class="table-responsive">
            <table id="pengajuanSayaTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="text-center ps-3" style="width: 44px;">No</th>
                        <th>Tiket &amp; Tanggal</th>
                        <th>Jenis &amp; Barang</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Catatan Admin RT</th>
                        <th class="text-end pe-3" style="width: 195px;">Aksi</th>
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
                                <span class="badge rounded-pill mb-1 {{ $p->jenis_badge_class }}" style="font-size: 0.68rem;">{{ $p->jenis_pengajuan }}</span>
                                <div class="fw-bold text-dark">{{ $p->nama_barang }}</div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $p->lokasi_ruangan }}</small>
                            </td>
                            <td class="small text-nowrap">
                                <div>Diajukan: <strong>{{ $p->jumlah }} {{ $p->satuan }}</strong></div>
                                @if ($p->jumlah_disetujui !== null)
                                    <div class="text-success">Disetujui: <strong>{{ $p->jumlah_disetujui }} {{ $p->satuan }}</strong></div>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $p->status_badge_class }}">
                                    <i class="bi {{ $p->status_icon }} me-1"></i>{{ $p->status }}
                                </span>
                            </td>
                            <td class="small text-muted" style="max-width: 240px;">
                                {{ $p->catatan_admin ? \Illuminate\Support\Str::limit($p->catatan_admin, 75) : '-' }}
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('pengajuan.show', $p) }}" class="btn btn-light border btn-sm rounded-3" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if ($p->isEditableByOwner())
                                    <a href="{{ route('pengajuan.edit', $p) }}" class="btn btn-light border btn-sm rounded-3 text-primary" title="Edit Pengajuan">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pengajuan.destroy', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                            data-title="Batalkan & Hapus {{ $p->kode_tiket }}?"
                                            data-text="Pengajuan ini akan dihapus permanen."
                                            title="Hapus Pengajuan">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif

                                @if ($p->canBeConfirmedByOwner())
                                    <form action="{{ route('pengajuan.confirm', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="button" class="btn btn-success btn-sm rounded-3 fw-semibold btn-confirm-received"
                                            data-kode="{{ $p->kode_tiket }}"
                                            title="Konfirmasi Barang Sudah Diterima / Perbaikan Selesai">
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
        const dt = new DataTable('#pengajuanSayaTable', {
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
                searchPlaceholder: 'Cari tiket, barang, catatan...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ pengajuan',
                infoEmpty: 'Belum ada pengajuan',
                zeroRecords: 'Tidak ada pengajuan yang cocok.',
                emptyTable: 'Anda belum pernah membuat pengajuan. Klik "+ Buat Pengajuan Baru".',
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

        const wrapper = document.querySelector('#pengajuanSayaTable_wrapper');
        if (wrapper) {
            const rows = wrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }
    });
</script>
@endpush
