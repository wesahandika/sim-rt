@extends('layouts.app')

@section('title', 'Dashboard Eksekutif')

@push('styles')
<style>
    .exec-hero {
        background: linear-gradient(95deg, #1d4ed8 0%, #1e56a8 62%, #15803d 100%);
        color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 28px rgba(30, 86, 168, 0.22);
    }

    .kpi-card-exec {
        background: var(--simrt-surface);
        border: 1px solid var(--simrt-border);
        border-radius: 14px;
        border-top-width: 4px;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
        text-decoration: none;
        color: inherit;
    }

    .kpi-card-exec:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    }

    .kpi-top-blue { border-top-color: #2563eb; }
    .kpi-top-green { border-top-color: #16a34a; }
    .kpi-top-amber { border-top-color: #d97706; }
    .kpi-top-red { border-top-color: #dc2626; }

    .room-status-card {
        border-radius: 12px;
        border: 1px solid var(--simrt-border);
        padding: 0.85rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .room-status-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .room-tone-success {
        background: rgba(22, 163, 74, 0.07);
        border-color: rgba(22, 163, 74, 0.25);
    }

    .room-tone-warning {
        background: rgba(217, 119, 6, 0.08);
        border-color: rgba(217, 119, 6, 0.28);
    }

    .room-tone-danger {
        background: rgba(220, 38, 38, 0.08);
        border-color: rgba(220, 38, 38, 0.28);
    }

    .exec-mini-box {
        background: var(--simrt-surface-alt);
        border: 1px solid var(--simrt-border);
        border-radius: 12px;
        padding: 0.75rem 0.5rem;
        text-align: center;
    }

    .cat-bar-gradient {
        background: linear-gradient(90deg, #1d4ed8 0%, #2f6fc4 60%, #16a34a 100%);
        border-radius: 99px;
    }
</style>
@endpush

@section('content')
    @php
        $user = auth()->user();
    @endphp

    {{-- Banner Header Eksekutif ala Dashboard RSUD --}}
    <div class="exec-hero p-3 p-md-4 mb-3">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
            <div class="d-flex align-items-center gap-3">
                @if (!empty($appLogoUrl))
                    <img src="{{ $appLogoUrl }}" alt="Logo" class="rounded-3 bg-white p-1 shadow-sm flex-shrink-0" style="width: 52px; height: 52px; object-fit: contain;">
                @else
                    <div class="rounded-3 bg-white bg-opacity-25 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                        <i class="bi bi-hospital fs-3 text-white"></i>
                    </div>
                @endif
                <div>
                    <h1 class="h5 fw-bold mb-0">Dashboard Inventaris &amp; Kondisi Barang Rumah Tangga</h1>
                    <div class="small opacity-90">
                        {{ $institutionName }} • {{ $sapaan }}, <strong>{{ $user->name }}</strong> ({{ $user->role_label }})
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-white bg-opacity-25 text-white fw-semibold px-3 py-2 rounded-3">
                    <i class="bi bi-clock me-1"></i> Update: {{ now()->format('d/m/Y H:i') }} WIB
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm rounded-3 fw-semibold px-3 py-2">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </a>
                <button type="button" id="btnModeTv" class="btn btn-light btn-sm rounded-3 fw-semibold px-3 py-2">
                    <i class="bi bi-tv me-1"></i> <span id="btnModeTvText">Mode TV</span>
                </button>
                <a href="{{ route('barang.report.print', request()->only(['kategori', 'kondisi'])) }}" target="_blank" class="btn btn-light btn-sm rounded-3 fw-semibold px-3 py-2">
                    <i class="bi bi-printer-fill me-1"></i> Cetak / PDF
                </a>
                <a href="{{ route('barang.create') }}" class="btn btn-warning btn-sm rounded-3 fw-bold px-3 py-2 text-dark shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> + Catat Barang Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Bar Filter Cepat Dashboard (Tahun Acuan, Triwulan/Bulan, Kategori, Kondisi ala RSUD) --}}
    <div class="card-simrt p-3 mb-4">
        <form action="{{ route('dashboard') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3 col-lg-2">
                <label for="dashTahun" class="form-label text-uppercase fw-bold text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Tahun Acuan</label>
                <select name="tahun" id="dashTahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="semua" @selected($filterTahun === 'semua')>Semua Tahun</option>
                    @foreach ($tahunOptions as $thn)
                        <option value="{{ $thn }}" @selected($filterTahun === (string) $thn)>Tahun {{ $thn }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="dashPeriode" class="form-label text-uppercase fw-bold text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Periode / Bulan</label>
                <select name="periode" id="dashPeriode" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($periodeOptions as $key => $label)
                        <option value="{{ $key }}" @selected($filterPeriode === (string) $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="dashKategori" class="form-label text-uppercase fw-bold text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Kategori Barang</label>
                <select name="kategori" id="dashKategori" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected($filterKategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="dashKondisi" class="form-label text-uppercase fw-bold text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Kondisi Barang</label>
                <select name="kondisi" id="dashKondisi" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kondisi</option>
                    @foreach (\App\Models\Barang::KONDISI_LIST as $knd)
                        <option value="{{ $knd }}" @selected($filterKondisi === $knd)>{{ $knd }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3 d-flex justify-content-end gap-2">
                @if ($filterTahun !== 'semua' || $filterPeriode !== 'setahun' || filled($filterKategori) || filled($filterKondisi))
                    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-sm rounded-3 px-3 py-2 w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                    </a>
                @else
                    <a href="{{ route('barang.export.excel') }}" class="btn btn-outline-success btn-sm rounded-3 px-3 py-2 w-100 fw-semibold">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Unduh Excel (.xlsx)
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- 4 Kartu KPI Bergaris Atas Warna --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('barang.index') }}" class="kpi-card-exec kpi-top-blue p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Total Inventaris</span>
                    <span class="badge bg-primary-subtle text-primary rounded-2"><i class="bi bi-box-seam-fill"></i></span>
                </div>
                <div class="h2 fw-bold mb-0">{{ number_format($totalBarang) }}</div>
                <div class="small text-muted">Jenis barang tercatat</div>
                <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                    <span class="text-primary fw-bold">{{ number_format($totalUnit) }} Unit</span>
                    <span class="text-muted">{{ $totalRuangan }} Ruangan</span>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('barang.index', ['kondisi' => 'Baik']) }}" class="kpi-card-exec kpi-top-green p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Kondisi Baik</span>
                    <span class="badge bg-success-subtle text-success rounded-2"><i class="bi bi-check-circle-fill"></i></span>
                </div>
                <div class="h2 fw-bold mb-0 text-success">{{ number_format($ringkasanKondisi['Baik']['item']) }}</div>
                <div class="small text-muted">{{ number_format($ringkasanKondisi['Baik']['unit']) }} unit siap pakai</div>
                <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                    <span class="text-success fw-bold"><i class="bi bi-arrow-up-short"></i>{{ $ringkasanKondisi['Baik']['persen'] }}%</span>
                    <span class="text-muted">Layak operasional</span>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('barang.index', ['kondisi' => 'Perlu Perbaikan']) }}" class="kpi-card-exec kpi-top-amber p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Perlu Perbaikan</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-2"><i class="bi bi-wrench-adjustable-circle-fill"></i></span>
                </div>
                <div class="h2 fw-bold mb-0 text-warning-emphasis">{{ number_format($ringkasanKondisi['Perlu Perbaikan']['item']) }}</div>
                <div class="small text-muted">{{ number_format($ringkasanKondisi['Perlu Perbaikan']['unit']) }} unit butuh servis</div>
                <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                    <span class="text-warning-emphasis fw-bold">{{ $ringkasanKondisi['Perlu Perbaikan']['persen'] }}%</span>
                    <span class="text-muted">Jadwalkan teknisi</span>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('barang.index', ['kondisi' => 'Rusak']) }}" class="kpi-card-exec kpi-top-red p-3 d-block h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Kondisi Rusak</span>
                    <span class="badge bg-danger-subtle text-danger rounded-2"><i class="bi bi-x-octagon-fill"></i></span>
                </div>
                <div class="h2 fw-bold mb-0 text-danger">{{ number_format($ringkasanKondisi['Rusak']['item']) }}</div>
                <div class="small text-muted">{{ number_format($ringkasanKondisi['Rusak']['unit']) }} unit tidak layak</div>
                <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                    <span class="text-danger fw-bold">{{ $ringkasanKondisi['Rusak']['persen'] }}%</span>
                    <span class="text-muted">Usulan penggantian</span>
                </div>
            </a>
        </div>
    </div>

    {{-- Baris Command Center Pengajuan: Kartu Tiket + 5 Pengajuan Terbaru Menunggu Tindakan --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4 d-flex flex-column gap-3">
            <a href="{{ route('pengajuan.admin.index', ['status' => 'Menunggu']) }}" class="kpi-card-exec kpi-top-amber p-3 d-block">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Tiket Pengajuan Menunggu</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-2"><i class="bi bi-bell-fill"></i></span>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="h2 fw-bold mb-0 text-warning-emphasis">{{ number_format($tiketMenunggu) }}</div>
                    <span class="small text-muted">tiket perlu persetujuan</span>
                </div>
            </a>

            <a href="{{ route('pengajuan.admin.index') }}" class="kpi-card-exec kpi-top-blue p-3 d-block">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.04em;">Tiket Diproses &amp; Selesai</span>
                    <span class="badge bg-primary-subtle text-primary rounded-2"><i class="bi bi-check2-all"></i></span>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="h2 fw-bold mb-0 text-primary">{{ number_format($tiketDiproses) }}</div>
                    <span class="small text-muted">({{ $tiketDisetujui }} disetujui, {{ $tiketSelesai }} selesai)</span>
                </div>
            </a>
        </div>

        <div class="col-lg-8">
            <div class="card-simrt p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <h2 class="h6 fw-bold mb-0"><i class="bi bi-inbox-fill text-warning me-1"></i> 5 Pengajuan Terbaru Menunggu Tindakan</h2>
                        <small class="text-muted">Klik Tinjau untuk menyetujui, menolak, atau melihat foto bukti</small>
                    </div>
                    <a href="{{ route('pengajuan.admin.index') }}" class="btn btn-outline-simrt btn-sm rounded-3">Semua Pengajuan</a>
                </div>

                @if ($pengajuanMenungguTerbaru->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-check-circle fs-2 text-success d-block mb-1"></i>
                        Tidak ada tiket pengajuan yang menunggu tindakan saat ini.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Tiket</th>
                                    <th>Pemohon / Ruangan</th>
                                    <th>Jenis &amp; Barang</th>
                                    <th>Jumlah</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengajuanMenungguTerbaru as $req)
                                    <tr>
                                        <td class="text-nowrap">
                                            <span class="badge bg-light text-dark border font-monospace">{{ $req->kode_tiket }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $req->pemohon?->name ?? '-' }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $req->lokasi_ruangan }}</div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $req->jenis_badge_class }}" style="font-size: 0.65rem;">{{ $req->jenis_pengajuan === 'Aduan Barang Rusak' ? 'Aduan Rusak' : 'Permintaan' }}</span>
                                            <div class="fw-medium text-dark">{{ \Illuminate\Support\Str::limit($req->nama_barang, 34) }}</div>
                                        </td>
                                        <td class="text-nowrap fw-semibold">{{ $req->jumlah }} {{ $req->satuan }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('pengajuan.show', $req) }}" class="btn btn-simrt btn-sm rounded-3 py-1 px-2">
                                                <i class="bi bi-clipboard-check me-1"></i>Tinjau
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Baris Grafik Analitik (Chart.js: Donut Kondisi + Bar Kategori + Line Tren) --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card-simrt p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-pie-chart-fill text-primary me-1"></i> Komposisi Kondisi Barang</h2>
                    <span class="badge bg-success-subtle text-success">{{ $persenLayak }}% Layak</span>
                </div>
                <div style="height: 235px; position: relative;">
                    <canvas id="chartKondisiDonut"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-simrt p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-bar-chart-fill text-success me-1"></i> Barang per Kategori</h2>
                    <span class="small text-muted">Item vs Unit</span>
                </div>
                <div style="height: 235px; position: relative;">
                    <canvas id="chartKategoriBar"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-simrt p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up-arrow text-info me-1"></i> Tren Pencatatan (6 Bulan)</h2>
                    <span class="small text-muted">Aktivitas RT</span>
                </div>
                <div style="height: 235px; position: relative;">
                    <canvas id="chartTrenLine"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Status Kondisi per Ruangan / Lokasi (ala Keterisian Bed per Ruangan RSUD) --}}
    <div class="card-simrt p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-building-check text-danger me-1"></i> Monitoring Kondisi Barang per Ruangan / Lokasi (Real-Time)</h2>
                <small class="text-muted">Klik kartu ruangan untuk langsung membuka daftar barang di ruangan tersebut</small>
            </div>
            <div class="d-flex flex-wrap gap-2 small">
                <span><span class="badge bg-success me-1">&nbsp;</span>Layak Pakai</span>
                <span><span class="badge bg-warning me-1">&nbsp;</span>Perlu Servis</span>
                <span><span class="badge bg-danger me-1">&nbsp;</span>Ada Rusak</span>
            </div>
        </div>

        @if ($ringkasanRuangan->isEmpty())
            <div class="text-center py-4 text-muted small">Belum ada data ruangan tercatat pada filter ini.</div>
        @else
            <div class="row g-3">
                @foreach ($ringkasanRuangan as $ruang)
                    @php
                        $badgeTone = match ($ruang['tone']) {
                            'danger' => 'bg-danger-subtle text-danger',
                            'warning' => 'bg-warning-subtle text-warning-emphasis',
                            default => 'bg-success-subtle text-success',
                        };
                        $barColor = match ($ruang['tone']) {
                            'danger' => '#dc2626',
                            'warning' => '#d97706',
                            default => '#16a34a',
                        };
                    @endphp
                    <div class="col-12 col-sm-6 col-xl-3">
                        <a href="{{ route('barang.index', ['search' => $ruang['lokasi']]) }}" class="room-status-card room-tone-{{ $ruang['tone'] }} h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <div class="fw-bold small text-dark text-truncate" title="{{ $ruang['lokasi'] }}">{{ $ruang['lokasi'] }}</div>
                                <span class="badge rounded-pill flex-shrink-0 {{ $badgeTone }}" style="font-size: 0.68rem;">
                                    {{ $ruang['persen_baik'] }}% • {{ $ruang['label'] }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between text-muted mb-2" style="font-size: 0.74rem;">
                                <span>{{ $ruang['item'] }} item ({{ $ruang['unit'] }} unit)</span>
                                <span>
                                    @if ($ruang['rusak'] > 0)
                                        <strong class="text-danger">{{ $ruang['rusak'] }} rusak</strong>
                                    @elseif ($ruang['perbaikan'] > 0)
                                        <strong class="text-warning-emphasis">{{ $ruang['perbaikan'] }} servis</strong>
                                    @else
                                        <strong class="text-success">Semua baik</strong>
                                    @endif
                                </span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 99px; background: rgba(148, 163, 184, 0.25);">
                                <div class="progress-bar" style="width: {{ max($ruang['persen_baik'], 12) }}%; background: {{ $barColor }}; border-radius: 99px;"></div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Distribusi per Kategori (Horizontal Multi-Kolom) --}}
    <div class="card-simrt p-3 p-md-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-tags-fill text-primary me-1"></i> Distribusi Inventaris per Kategori</h2>
            <small class="text-muted">Klik kategori untuk memfilter daftar</small>
        </div>
        <div class="row g-3">
            @foreach ($ringkasanKategori as $kat)
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="{{ route('barang.index', ['kategori' => $kat['nama']]) }}" class="text-decoration-none text-dark d-block">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="fw-semibold">{{ $kat['nama'] }}</span>
                            <span><strong>{{ $kat['item'] }}</strong> item <span class="text-muted">({{ $kat['unit'] }} unit)</span></span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 99px; background-color: rgba(148, 163, 184, 0.22);">
                            <div class="progress-bar cat-bar-gradient" style="width: {{ max($kat['persen'], $kat['item'] > 0 ? 8 : 0) }}%;"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Baris Bawah: Ringkasan Eksekutif & Indikator Mutu + Barang Terbaru Dicatat --}}
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card-simrt p-3 p-md-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-clipboard2-pulse-fill text-danger me-1"></i> Ringkasan Eksekutif &amp; Indikator Mutu</h2>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-4">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Total <strong>{{ number_format($totalBarang) }} jenis barang</strong> (<strong>{{ number_format($totalUnit) }} unit</strong>) terdata rapi di <strong>{{ $totalRuangan }} ruangan/lokasi</strong>.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Tingkat kelayakan aset operasional saat ini mencapai <strong>{{ $persenLayak }}%</strong> dalam kondisi <strong>Baik</strong>.</span>
                    </li>
                    @if ($kategoriTerbanyak && $kategoriTerbanyak['unit'] > 0)
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-primary mt-1"></i>
                            <span>Kategori terbanyak adalah <strong>{{ $kategoriTerbanyak['nama'] }}</strong> dengan <strong>{{ $kategoriTerbanyak['unit'] }} unit</strong> ({{ $kategoriTerbanyak['item'] }} jenis barang).</span>
                        </li>
                    @endif
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi {{ $totalPerhatian > 0 ? 'bi-exclamation-triangle-fill text-warning' : 'bi-check-circle-fill text-success' }} mt-1"></i>
                        <span>
                            @if ($totalPerhatian > 0)
                                Terdapat <strong>{{ $totalPerhatian }} item</strong> butuh perhatian ({{ $ringkasanKondisi['Perlu Perbaikan']['item'] }} perlu perbaikan, {{ $ringkasanKondisi['Rusak']['item'] }} rusak).
                            @else
                                Seluruh barang dalam kondisi optimal tanpa laporan kerusakan.
                            @endif
                        </span>
                    </li>
                </ul>

                <div class="row g-2 mt-auto">
                    <div class="col-3">
                        <div class="exec-mini-box">
                            <div class="fw-bold text-primary">{{ $persenLayak }}%</div>
                            <div class="text-muted" style="font-size: 0.65rem;">LAYAK PAKAI</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="exec-mini-box">
                            <div class="fw-bold text-success">{{ $totalRuangan }}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">RUANGAN</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="exec-mini-box">
                            <div class="fw-bold text-info">{{ count($kategoriList) }}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">KATEGORI</div>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="exec-mini-box">
                            <div class="fw-bold text-warning-emphasis">{{ $bulanIniCount }}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">BULAN INI</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-simrt p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Barang Terbaru Dicatat</h2>
                        <small class="text-muted">Klik baris atau foto untuk melihat detail penuh</small>
                    </div>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-simrt btn-sm">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if ($barangTerbaru->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                        <p class="mb-3 small">Belum ada barang yang tercatat pada filter ini.</p>
                        <a href="{{ route('barang.create') }}" class="btn btn-simrt btn-sm">+ Catat Barang Baru</a>
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($barangTerbaru as $item)
                            <div class="p-2 px-3 border rounded-3 d-flex align-items-center gap-3 bg-white">
                                @if ($item->foto_url)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_barang }}" class="thumb-barang flex-shrink-0 btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                @else
                                    <div class="thumb-placeholder flex-shrink-0 btn-detail-barang" data-url="{{ route('barang.show', $item) }}" style="cursor: pointer;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif

                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.7rem;">{{ $item->kode_barang }}</span>
                                        <span class="badge rounded-pill {{ $item->kondisi_badge_class }}" style="font-size: 0.7rem;">{{ $item->kondisi }}</span>
                                    </div>
                                    <a href="#" class="fw-bold text-dark text-decoration-none d-block text-truncate mt-1 btn-detail-barang" data-url="{{ route('barang.show', $item) }}">
                                        {{ $item->nama_barang }}
                                    </a>
                                    <div class="text-muted d-flex flex-wrap gap-2" style="font-size: 0.76rem;">
                                        <span><i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi_ruangan }}</span>
                                        <span>• {{ $item->jumlah }} {{ $item->satuan }}</span>
                                        <span>• {{ $item->tanggal_catat?->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>

                                <div class="d-flex gap-1 flex-shrink-0">
                                    <button type="button" class="btn btn-light border btn-sm rounded-3 btn-detail-barang" data-url="{{ route('barang.show', $item) }}" title="Detail & Foto">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if ($user->canEditBarang($item))
                                        <a href="{{ route('barang.edit', $item) }}" class="btn btn-light border btn-sm rounded-3" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isDark = () => false;
        const textColor = () => isDark() ? '#cbd5e1' : '#475569';
        const gridColor = () => isDark() ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.22)';

        const kondisiData = [
            {{ $ringkasanKondisi['Baik']['item'] }},
            {{ $ringkasanKondisi['Perlu Perbaikan']['item'] }},
            {{ $ringkasanKondisi['Rusak']['item'] }}
        ];

        const katLabels = @json($ringkasanKategori->pluck('nama')->values());
        const katItems = @json($ringkasanKategori->pluck('item')->values());
        const katUnits = @json($ringkasanKategori->pluck('unit')->values());

        const trendLabels = @json($trendLabels);
        const trendItems = @json($trendItems);
        const trendUnits = @json($trendUnits);

        const charts = [];

        charts.push(new Chart(document.getElementById('chartKondisiDonut'), {
            type: 'doughnut',
            data: {
                labels: ['Baik', 'Perlu Perbaikan', 'Rusak'],
                datasets: [{
                    data: kondisiData,
                    backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'],
                    borderWidth: 2,
                    borderColor: isDark() ? '#0f172a' : '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor(), usePointStyle: true, padding: 14, font: { weight: '600', size: 12 } }
                    }
                }
            }
        }));

        charts.push(new Chart(document.getElementById('chartKategoriBar'), {
            type: 'bar',
            data: {
                labels: katLabels,
                datasets: [
                    { label: 'Jenis Item', data: katItems, backgroundColor: '#2563eb', borderRadius: 6 },
                    { label: 'Total Unit', data: katUnits, backgroundColor: '#10b981', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor(), usePointStyle: true, font: { size: 11, weight: '600' } }
                    }
                },
                scales: {
                    x: { ticks: { color: textColor(), font: { size: 10 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { color: textColor(), precision: 0 }, grid: { color: gridColor() } }
                }
            }
        }));

        charts.push(new Chart(document.getElementById('chartTrenLine'), {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        label: 'Barang Dicatat',
                        data: trendItems,
                        borderColor: '#0e9f8e',
                        backgroundColor: 'rgba(14, 159, 142, 0.14)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4
                    },
                    {
                        label: 'Total Unit',
                        data: trendUnits,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        fill: false,
                        tension: 0.35,
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor(), usePointStyle: true, font: { size: 11, weight: '600' } }
                    }
                },
                scales: {
                    x: { ticks: { color: textColor(), font: { size: 10 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { color: textColor(), precision: 0 }, grid: { color: gridColor() } }
                }
            }
        }));

        // Update warna chart saat user klik Mode Gelap / Terang
        document.getElementById('themeToggleBtn')?.addEventListener('click', function () {
            setTimeout(() => {
                charts.forEach(c => {
                    if (c.options.plugins?.legend?.labels) c.options.plugins.legend.labels.color = textColor();
                    if (c.options.scales?.x?.ticks) c.options.scales.x.ticks.color = textColor();
                    if (c.options.scales?.y?.ticks) c.options.scales.y.ticks.color = textColor();
                    if (c.options.scales?.y?.grid) c.options.scales.y.grid.color = gridColor();
                    if (c.config.type === 'doughnut') c.data.datasets[0].borderColor = isDark() ? '#0f172a' : '#ffffff';
                    c.update();
                    // Mode TV (Fullscreen tanpa sidebar untuk tampilan monitor kantor RT)
        const btnModeTv = document.getElementById('btnModeTv');
        const btnModeTvText = document.getElementById('btnModeTvText');
        btnModeTv?.addEventListener('click', function () {
            const active = document.body.classList.toggle('tv-mode');
            btnModeTvText.textContent = active ? 'Tutup TV' : 'Mode TV';
            if (active && document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else if (!active && document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
            setTimeout(() => charts.forEach(c => c.resize()), 150);
        });
    });
            }, 60);
            // Mode TV (Fullscreen tanpa sidebar untuk tampilan monitor kantor RT)
        const btnModeTv = document.getElementById('btnModeTv');
        const btnModeTvText = document.getElementById('btnModeTvText');
        btnModeTv?.addEventListener('click', function () {
            const active = document.body.classList.toggle('tv-mode');
            btnModeTvText.textContent = active ? 'Tutup TV' : 'Mode TV';
            if (active && document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else if (!active && document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
            setTimeout(() => charts.forEach(c => c.resize()), 150);
        });
    });
        // Mode TV (Fullscreen tanpa sidebar untuk tampilan monitor kantor RT)
        const btnModeTv = document.getElementById('btnModeTv');
        const btnModeTvText = document.getElementById('btnModeTvText');
        btnModeTv?.addEventListener('click', function () {
            const active = document.body.classList.toggle('tv-mode');
            btnModeTvText.textContent = active ? 'Tutup TV' : 'Mode TV';
            if (active && document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen().catch(() => {});
            } else if (!active && document.fullscreenElement && document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
            setTimeout(() => charts.forEach(c => c.resize()), 150);
        });
    });
</script>
@endpush
