@extends('layouts.app')

@section('title', 'Master Kategori Barang')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Master Kategori Barang</h1>
            <p class="text-muted small mb-0">Tambah, ubah, atau hapus kategori barang secara fleksibel sesuai kebutuhan Bagian Rumah Tangga.</p>
        </div>
        <button type="button" class="btn btn-simrt rounded-3 px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-3">
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-simrt overflow-hidden">
        <div class="table-responsive">
            <table id="kategoriDataTable" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="text-center ps-3" style="width: 50px;">No</th>
                        <th>Nama Kategori</th>
                        <th class="text-center" style="width: 120px;">Prefix Kode</th>
                        <th>Keterangan</th>
                        <th class="text-center" style="width: 140px;">Jumlah Barang</th>
                        <th class="text-end pe-3" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategoris as $idx => $kat)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-semibold">{{ $idx + 1 }}</td>
                            <td>
                                <span class="fw-bold text-dark">{{ $kat->nama_kategori }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info-emphasis border font-monospace">RT-{{ $kat->kode_prefix }}-xxxx</span>
                            </td>
                            <td class="small text-muted">{{ $kat->keterangan ?: '-' }}</td>
                            <td class="text-center" data-order="{{ $kat->total_barang }}">
                                <a href="{{ route('barang.index', ['kategori' => $kat->nama_kategori]) }}" class="badge rounded-pill bg-light text-dark border text-decoration-none px-3 py-2">
                                    {{ $kat->total_barang }} item ({{ $kat->total_unit }} unit)
                                </a>
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-light border btn-sm rounded-3 text-primary btn-edit-kategori"
                                    data-action="{{ route('kategori.update', $kat) }}"
                                    data-nama="{{ $kat->nama_kategori }}"
                                    data-prefix="{{ $kat->kode_prefix }}"
                                    data-keterangan="{{ $kat->keterangan }}"
                                    title="Edit Kategori">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('kategori.destroy', $kat) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-light border btn-sm rounded-3 text-danger btn-confirm-delete"
                                        data-title="Hapus kategori {{ $kat->nama_kategori }}?"
                                        data-text="{{ $kat->total_barang > 0 ? 'Kategori ini masih dipakai '.$kat->total_barang.' barang dan tidak akan bisa dihapus sampai barang dipindahkan.' : 'Kategori ini akan dihapus permanen.' }}"
                                        title="Hapus Kategori">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Kategori --}}
    <div class="modal fade" id="tambahKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold"><i class="bi bi-tag-fill text-success me-1"></i> Tambah Kategori Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add_nama_kategori" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="add_nama_kategori" name="nama_kategori" class="form-control" placeholder="Contoh: Alat Medis Ringan, Linen & Kasur" required>
                        </div>
                        <div class="mb-3">
                            <label for="add_kode_prefix" class="form-label small fw-semibold">Kode Prefix (Opsional)</label>
                            <input type="text" id="add_kode_prefix" name="kode_prefix" class="form-control text-uppercase" maxlength="20" placeholder="Otomatis dari nama, mis. LIN / IT">
                            <div class="form-text small">Preview kode otomatis: <code id="addPrefixPreview">RT-XXX-0001</code> (spasi otomatis dirapikan).</div>
                        </div>
                        <div class="mb-0">
                            <label for="add_keterangan" class="form-label small fw-semibold">Keterangan</label>
                            <textarea id="add_keterangan" name="keterangan" rows="2" class="form-control" placeholder="Deskripsi singkat barang yang masuk kategori ini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit Kategori --}}
    <div class="modal fade" id="editKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form id="editKategoriForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-1"></i> Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_kategori" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="edit_nama_kategori" name="nama_kategori" class="form-control" required>
                            <div class="form-text small">Jika nama berubah, seluruh barang pada kategori ini otomatis ikut terbarui.</div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_kode_prefix" class="form-label small fw-semibold">Kode Prefix</label>
                            <input type="text" id="edit_kode_prefix" name="kode_prefix" class="form-control text-uppercase" maxlength="20">
                        </div>
                        <div class="mb-0">
                            <label for="edit_keterangan" class="form-label small fw-semibold">Keterangan</label>
                            <textarea id="edit_keterangan" name="keterangan" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-simrt rounded-3 px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = new DataTable('#kategoriDataTable', {
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                ['10 Data', '25 Data', '50 Data', '100 Data', 'Semua Data']
            ],
            order: [],
            columnDefs: [
                { orderable: false, searchable: false, targets: [0, 5] }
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
                searchPlaceholder: 'Cari kategori...',
                info: 'Menampilkan _START_ s/d _END_ dari total _TOTAL_ kategori',
                infoEmpty: 'Menampilkan 0 kategori',
                zeroRecords: 'Tidak ada kategori yang cocok.',
                paginate: {
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        table.on('order.dt search.dt draw.dt', function () {
            const info = table.page.info();
            let i = info.start + 1;
            table.cells(null, 0, { search: 'applied', order: 'applied', page: 'current' }).every(function () {
                this.data(i++);
            });
        });

        const dtWrapper = document.querySelector('#kategoriDataTable_wrapper');
        if (dtWrapper) {
            const rows = dtWrapper.querySelectorAll(':scope > .row');
            if (rows[0]) rows[0].classList.add('px-3', 'pt-3', 'pb-2', 'g-2', 'align-items-center');
            if (rows[2]) rows[2].classList.add('px-3', 'py-3', 'bg-light', 'border-top', 'g-2', 'align-items-center', 'm-0');
        }

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-edit-kategori');
            if (!btn) return;
            document.getElementById('editKategoriForm').action = btn.dataset.action;
            document.getElementById('edit_nama_kategori').value = btn.dataset.nama || '';
            document.getElementById('edit_kode_prefix').value = btn.dataset.prefix || '';
            document.getElementById('edit_keterangan').value = btn.dataset.keterangan || '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editKategoriModal')).show();
        });

        const addNama = document.getElementById('add_nama_kategori');
        const addPrefix = document.getElementById('add_kode_prefix');
        const addPreview = document.getElementById('addPrefixPreview');

        function updateAddPreview() {
            const raw = (addPrefix.value || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 10);
            const fallback = (addNama.value || '').replace(/[^A-Za-z]/g, '').toUpperCase().slice(0, 3) || 'RTG';
            addPreview.textContent = `RT-${raw || fallback}-0001`;
        }

        addNama?.addEventListener('input', updateAddPreview);
        addPrefix?.addEventListener('input', updateAddPreview);
    });
</script>
@endpush
