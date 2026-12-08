@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

@if ($barangs->isEmpty())
    <div class="card-simrt p-5 text-center">
        <i class="bi bi-search fs-1 text-muted opacity-50 d-block mb-2"></i>
        <h2 class="h6 fw-bold text-dark mb-1">Data barang tidak ditemukan</h2>
        <p class="text-muted small mb-3">Coba ubah kata kunci pencarian, reset filter, atau catat barang baru.</p>
        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('barang.index') }}" class="btn btn-light border rounded-3 btn-sm">Reset Filter</a>
            <a href="{{ route('barang.create') }}" class="btn btn-simrt rounded-3 btn-sm">+ Catat Barang Baru</a>
        </div>
    </div>
@else
    {{-- Tampilan Tabel (Desktop & Tablet) --}}
    <div class="card-simrt overflow-hidden d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-3" style="width: 78px;">Foto</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Lokasi / Ruangan</th>
                        <th>Kondisi</th>
                        <th>Tgl Catat</th>
                        <th class="text-end pe-3" style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangs as $item)
                        <tr>
                            <td class="ps-3">
                                @if ($item->foto_url)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="thumb-barang btn-detail-barang" data-url="{{ route('barang.show', $item) }}" title="Klik untuk melihat foto & detail">
                                @else
                                    <div class="thumb-placeholder btn-detail-barang" data-url="{{ route('barang.show', $item) }}" style="cursor: pointer;" title="Lihat detail">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border mb-1" style="font-size: 0.72rem;">{{ $item->kode_barang }}</span>
                                <a href="#" class="d-block fw-bold text-dark text-decoration-none btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                    {{ $item->nama_barang }}
                                </a>
                                <small class="text-muted">Dicatat: {{ $item->pencatat?->name ?? 'Sistem' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill fw-semibold">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="fw-semibold text-nowrap">{{ $item->jumlah }} {{ $item->satuan }}</td>
                            <td>
                                <div class="small fw-medium text-dark">
                                    <i class="bi bi-geo-alt text-muted me-1"></i>{{ $item->lokasi_ruangan }}
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $item->kondisi_badge_class }}">
                                    <i class="bi {{ $item->kondisi_icon }} me-1"></i>{{ $item->kondisi }}
                                </span>
                            </td>
                            <td class="small text-muted text-nowrap">
                                {{ $item->tanggal_catat?->translatedFormat('d M Y') }}
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <button type="button" class="btn btn-light border btn-sm rounded-3 btn-detail-barang" data-url="{{ route('barang.show', $item) }}" title="Detail & Foto Penuh">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('barang.edit', $item) }}" class="btn btn-light border btn-sm rounded-3 text-primary" title="Edit Barang">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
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

    {{-- Tampilan Kartu Khusus Mobile (Tanpa Scroll Horizontal) --}}
    <div class="d-flex flex-column gap-3 d-md-none">
        @foreach ($barangs as $item)
            <div class="card-simrt p-3">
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
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $item->kode_barang }}</span>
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
                        <a href="{{ route('barang.edit', $item) }}" class="btn btn-outline-simrt btn-sm rounded-3">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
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
        @endforeach
    </div>

    @if ($barangs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $barangs->links() }}
        </div>
    @endif
@endif
