@extends('layouts.app')

@section('title', 'Daftar Barang Rumah Tangga')

@push('styles')
<style>
    .table-simrt thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .table-simrt tbody td {
        vertical-align: middle;
    }

    .dt-top-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1rem 0.5rem;
    }

    .dt-bottom-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem 1rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
</style>
@endpush

@section('content')
    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser->isAdmin();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Daftar Barang Rumah Tangga</h1>
            <p class="text-muted small mb-0">
                Total tercatat: <strong class="text-dark" id="totalHasilBadge">{{ $totalHasil }}</strong> barang operasional.
                @if (! $isAdmin)
                    <span class="ms-1 text-info-emphasis">• Anda dapat mengedit barang yang Anda catat sendiri.</span>
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($isAdmin)
                <a href="{{ route('barang.export.excel', request()->only(['search', 'kategori', 'kondisi'])) }}" id="btnExportExcel" class="btn btn-success rounded-3 fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel (.xlsx)
                </a>
                <a href="{{ route('barang.report.print', request()->only(['search', 'kategori', 'kondisi'])) }}" target="_blank" id="btnPrintReport" class="btn btn-outline-primary rounded-3 fw-semibold">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                </a>
                <a href="{{ route('barang.export.csv', request()->only(['search', 'kategori', 'kondisi'])) }}" id="btnExportCsv" class="btn btn-outline-secondary rounded-3 fw-semibold">
                    <i class="bi bi-filetype-csv me-1"></i> CSV
                </a>
            @endif
            <a href="{{ route('barang.create') }}" class="btn btn-simrt rounded-3 px-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Catat Barang Baru
            </a>
        </div>
    </div>

    {{-- Bar Filter Kategori & Kondisi (Instan + Sinkron ke Ekspor Excel/CSV) --}}
    <div class="card-simrt p-3 mb-4">
        <form action="{{ route('barang.index') }}" method="GET" id="filterForm" class="row g-2 align-items-end">
            <div class="col-12 col-sm-5 col-lg-4">
                <label for="kategoriFilter" class="form-label small fw-semibold text-muted mb-1">Filter Kategori</label>
                <select name="kategori" id="kategoriFilter" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-5 col-lg-4">
                <label for="kondisiFilter" class="form-label small fw-semibold text-muted mb-1">Filter Kondisi</label>
                <select name="kondisi" id="kondisiFilter" class="form-select">
                    <option value="">Semua Kondisi</option>
                    @foreach ($kondisiList as $knd)
                        <option value="{{ $knd }}" @selected($kondisi === $knd)>{{ $knd }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-2 col-lg-4 d-flex justify-content-sm-end gap-2">
                <button type="button" id="btnResetFilter" class="btn btn-light border rounded-3 px-3 py-2 w-100 w-sm-auto" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </form>
    </div>

    {{-- TAMPILAN TABEL DATATABLES (Desktop & Tablet) --}}
    <div class="card-simrt overflow-hidden d-none d-md-block">
        <div class="table-responsive">
            <table id="barangDataTable" class="table table-hover table-simrt align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center ps-3" style="width: 48px;">No</th>
                        <th class="text-center" style="width: 72px;">Foto</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th class="text-nowrap">Jumlah</th>
                        <th>Lokasi / Ruangan</th>
                        <th>Kondisi</th>
                        <th class="text-nowrap">Tgl Catat</th>
                        <th class="text-end pe-3" style="width: 145px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangs as $index => $item)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td class="text-center">
                                @if ($item->foto_url)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="thumb-barang btn-detail-barang" data-url="{{ route('barang.show', $item) }}" title="Klik untuk melihat foto & detail">
                                @else
                                    <div class="thumb-placeholder btn-detail-barang" data-url="{{ route('barang.show', $item) }}" style="cursor: pointer;" title="Lihat detail">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border mb-1 font-monospace" style="font-size: 0.72rem;">{{ $item->kode_barang }}</span>
                                <a href="#" class="d-block fw-bold text-dark text-decoration-none btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                    {{ $item->nama_barang }}
                                </a>
                                <small class="text-muted">Dicatat: {{ $item->pencatat?->name ?? 'Sistem' }}</small>
                            </td>
                            <td data-search="{{ $item->kategori }}">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill fw-semibold">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="fw-semibold text-nowrap" data-order="{{ $item->jumlah }}">
                                {{ $item->jumlah }} {{ $item->satuan }}
                            </td>
                            <td>
                                <div class="small fw-medium text-dark">
                                    <i class="bi bi-geo-alt text-muted me-1"></i>{{ $item->lokasi_ruangan }}
                                </div>
                            </td>
                            <td data-search="{{ $item->kondisi }}">
                                <span class="badge rounded-pill {{ $item->kondisi_badge_class }}">
                                    <i class="bi {{ $item->kondisi_icon }} me-1"></i>{{ $item->kondisi }}
                                </span>
                            </td>
                            <td class="small text-muted text-nowrap" data-order="{{ $item->tanggal_catat?->format('Y-m-d') ?? '' }}">
                                {{ $item->tanggal_catat?->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-light border btn-sm rounded-3 btn-detail-barang" data-url="{{ route('barang.show', $item) }}" title="Detail & Foto Penuh">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('barang.label', $item) }}" target="_blank" class="btn btn-light border btn-sm rounded-3 text-secondary" title="Cetak Label">
                                    <i class="bi bi-printer"></i>
                                </a>
                                @if ($currentUser->canEditBarang($item))
                                    <a href="{{ route('barang.edit', $item) }}" class="btn btn-light border btn-sm rounded-3 text-primary" title="Edit Barang">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                                @if ($isAdmin)
                                    <form action="{{ route('barang.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                            data-title="Hapus {{ $item->nama_barang }}?"
                                            data-text="Kode {{ $item->kode_barang }} beserta fotonya akan dihapus permanen."
                                            title="Hapus Barang">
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

    {{-- TAMPILAN KARTU KHUSUS MOBILE (Lengkap dengan Pencarian & Pilih Jumlah Tampil 10/25/50/100/Semua) --}}
    <div class="d-md-none">
        <div class="card-simrt p-3 mb-3">
            <div class="row g-2">
                <div class="col-7">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="mobileSearchInput" value="{{ $search }}" class="form-control border-start-0" placeholder="Cari barang / ruangan...">
                    </div>
                </div>
                <div class="col-5">
                    <select id="mobileLengthSelect" class="form-select form-select-sm fw-semibold">
                        <option value="10" selected>10 Data</option>
                        <option value="25">25 Data</option>
                        <option value="50">50 Data</option>
                        <option value="100">100 Data</option>
                        <option value="-1">Semua Data</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="mobileCardList" class="d-flex flex-column gap-3">
            @forelse ($barangs as $item)
                <div class="card-simrt p-3 mobile-barang-card"
                     data-kategori="{{ $item->kategori }}"
                     data-kondisi="{{ $item->kondisi }}"
                     data-search="{{ strtolower($item->kode_barang.' '.$item->nama_barang.' '.$item->lokasi_ruangan.' '.$item->kategori.' '.$item->kondisi) }}">
                    <div class="d-flex gap-3">
                        @if ($item->foto_url)
                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="thumb-barang flex-shrink-0 btn-detail-barang" style="width: 72px; height: 72px;" data-url="{{ route('barang.show', $item) }}">
                        @else
                            <div class="thumb-placeholder flex-shrink-0 btn-detail-barang" style="width: 72px; height: 72px; cursor: pointer;" data-url="{{ route('barang.show', $item) }}">
                                <i class="bi bi-image fs-4"></i>
                            </div>
                        @endif

                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-start gap-1">
                                <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.7rem;">{{ $item->kode_barang }}</span>
                                <span class="badge rounded-pill {{ $item->kondisi_badge_class }}" style="font-size: 0.7rem;">{{ $item->kondisi }}</span>
                            </div>
                            <a href="#" class="fw-bold text-dark text-decoration-none d-block mt-1 btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                {{ $item->nama_barang }}
                            </a>
                            <div class="small text-muted mt-1">
                                <div><i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi_ruangan }}</div>
                                <div>{{ $item->kategori }} • <strong class="text-dark">{{ $item->jumlah }} {{ $item->satuan }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top gap-2">
                        <small class="text-muted">{{ $item->tanggal_catat?->translatedFormat('d M Y') }}</small>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                <i class="bi bi-eye me-1"></i>Detail
                            </button>
                            @if ($currentUser->canEditBarang($item))
                                <a href="{{ route('barang.edit', $item) }}" class="btn btn-outline-simrt btn-sm rounded-3">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                            @endif
                            @if ($isAdmin)
                                <form action="{{ route('barang.destroy', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 btn-confirm-delete"
                                        data-title="Hapus {{ $item->nama_barang }}?"
                                        data-text="Data dan foto barang ini akan dihapus permanen.">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="card-simrt p-5 text-center">
                    <i class="bi bi-inbox fs-1 text-muted opacity-50 d-block mb-2"></i>
                    <p class="text-muted small mb-0">Belum ada data barang tercatat.</p>
                </div>
            @endforelse
        </div>
        <div id="mobileEmptyState" class="card-simrt p-4 text-center d-none">
            <i class="bi bi-search fs-2 text-muted opacity-50 d-block mb-1"></i>
            <span class="small text-muted">Tidak ada barang yang cocok dengan filter.</span>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kategoriFilter = document.getElementById('kategoriFilter');
        const kondisiFilter = document.getElementById('kondisiFilter');
        const btnReset = document.getElementById('btnResetFilter');
        const btnExportExcel = document.getElementById('btnExportExcel');
        const btnExportCsv = document.getElementById('btnExportCsv');
        const btnPrintReport = document.getElementById('btnPrintReport');
        const totalBadge = document.getElementById('totalHasilBadge');
        const excelBaseUrl = "{{ route('barang.export.excel') }}";
        const csvBaseUrl = "{{ route('barang.export.csv') }}";
        const printBaseUrl = "{{ route('barang.report.print') }}";
        const indexBaseUrl = "{{ route('barang.index') }}";
        const initialSearch = @json($search);
        const hasServerPrefilter = @json(filled($search) || filled($kategori) || filled($kondisi));

        const table = new DataTable('#barangDataTable', {
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                ['10 Data', '25 Data', '50 Data', '100 Data', 'Semua Data']
            ],
            order: [],
            search: {
                search: initialSearch || ''
            },
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 1, 8] }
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
                searchPlaceholder: 'Ketik Nama / Kode / Ruangan...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ barang',
                infoEmpty: 'Menampilkan 0 dari 0 barang',
                infoFiltered: '(difilter dari _MAX_ total barang)',
                zeroRecords: 'Tidak ada data barang yang sesuai pencarian atau filter.',
                emptyTable: 'Belum ada data barang tercatat.',
                paginate: {
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        // Penomoran ulang kolom No otomatis saat sort/filter/paging
        table.on('order.dt search.dt draw.dt', function () {
            const info = table.page.info();
            let i = info.start + 1;
            table.cells(null, 0, { search: 'applied', order: 'applied', page: 'current' }).every(function () {
                this.data(i++);
            });
            totalBadge.textContent = info.recordsDisplay;
            syncExportUrls();
        });

        function applyColumnFilters() {
            const kat = kategoriFilter.value;
            const knd = kondisiFilter.value;

            table.column(3).search(kat ? '^' + escapeRegex(kat) + '$' : '', true, false);
            table.column(6).search(knd ? '^' + escapeRegex(knd) + '$' : '', true, false);
            table.draw();

            applyMobileFilters();
            syncExportUrls();
        }

        function escapeRegex(str) {
            return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function syncExportUrls() {
            const params = new URLSearchParams();
            const searchVal = table.search().trim() || (document.getElementById('mobileSearchInput')?.value.trim() ?? '');
            if (searchVal) params.set('search', searchVal);
            if (kategoriFilter.value) params.set('kategori', kategoriFilter.value);
            if (kondisiFilter.value) params.set('kondisi', kondisiFilter.value);

            const qs = params.toString();
            if (btnExportExcel) btnExportExcel.href = qs ? `${excelBaseUrl}?${qs}` : excelBaseUrl;
            if (btnExportCsv) btnExportCsv.href = qs ? `${csvBaseUrl}?${qs}` : csvBaseUrl;
            if (btnPrintReport) btnPrintReport.href = qs ? `${printBaseUrl}?${qs}` : printBaseUrl;

            const cleanUrl = qs ? `${indexBaseUrl}?${qs}` : indexBaseUrl;
            window.history.replaceState({}, '', cleanUrl);
        }

        // Mobile card filter & limit (10/25/50/100/Semua)
        const mobileSearch = document.getElementById('mobileSearchInput');
        const mobileLength = document.getElementById('mobileLengthSelect');
        const mobileCards = Array.from(document.querySelectorAll('.mobile-barang-card'));
        const mobileEmpty = document.getElementById('mobileEmptyState');

        function applyMobileFilters() {
            if (!mobileCards.length) return;
            const q = (mobileSearch?.value || '').trim().toLowerCase();
            const kat = kategoriFilter.value;
            const knd = kondisiFilter.value;
            const limit = parseInt(mobileLength?.value || '10', 10);

            let matched = 0;
            mobileCards.forEach(card => {
                const okKat = !kat || card.dataset.kategori === kat;
                const okKnd = !knd || card.dataset.kondisi === knd;
                const okQ = !q || card.dataset.search.includes(q);
                if (okKat && okKnd && okQ) {
                    matched++;
                    const show = limit === -1 || matched <= limit;
                    card.classList.toggle('d-none', !show);
                } else {
                    card.classList.add('d-none');
                }
            });

            if (mobileEmpty) {
                mobileEmpty.classList.toggle('d-none', matched > 0);
            }
        }

        function handleFilterChange() {
            if (hasServerPrefilter) {
                const params = new URLSearchParams();
                if (kategoriFilter.value) params.set('kategori', kategoriFilter.value);
                if (kondisiFilter.value) params.set('kondisi', kondisiFilter.value);
                const qs = params.toString();
                window.location.href = qs ? `${indexBaseUrl}?${qs}` : indexBaseUrl;
                return;
            }
            applyColumnFilters();
        }

        kategoriFilter.addEventListener('change', handleFilterChange);
        kondisiFilter.addEventListener('change', handleFilterChange);
        mobileSearch?.addEventListener('input', () => { applyMobileFilters(); syncExportUrls(); });
        mobileLength?.addEventListener('change', applyMobileFilters);

        btnReset.addEventListener('click', function () {
            if (hasServerPrefilter) {
                window.location.href = indexBaseUrl;
                return;
            }
            kategoriFilter.value = '';
            kondisiFilter.value = '';
            if (mobileSearch) mobileSearch.value = '';
            if (mobileLength) mobileLength.value = '10';
            table.search('');
            applyColumnFilters();
        });

        // Rapikan padding bar atas/bawah DataTables di dalam card
        const dtWrapper = document.querySelector('#barangDataTable_wrapper');
        if (dtWrapper) {
            const rows = dtWrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }

        applyColumnFilters();
    });
</script>
@endpush
