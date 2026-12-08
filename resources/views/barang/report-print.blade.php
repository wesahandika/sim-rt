<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekap Barang — SIM-RT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            padding: 1.5rem;
        }
        .report-sheet {
            background: #ffffff;
            max-width: 1180px;
            margin: 0 auto;
            padding: 1.75rem;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
        }
        .kop-surat {
            border-bottom: 3px double #1e56a8;
            padding-bottom: 0.9rem;
            margin-bottom: 1.1rem;
        }
        .kop-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            border-radius: 10px;
        }
        .table-report {
            font-size: 0.8rem;
            border-color: #cbd5e1;
        }
        .table-report thead th {
            background: #0f172a !important;
            color: #ffffff !important;
            text-align: center;
            vertical-align: middle;
            font-weight: 700;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge-baik { background: #dcfce7; color: #15803d; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .badge-perbaikan { background: #fef3c7; color: #b45309; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .badge-rusak { background: #fee2e2; color: #b91c1c; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .report-sheet {
                box-shadow: none;
                max-width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="text-center mb-3 no-print d-flex justify-content-center gap-2">
        <button onclick="window.print()" class="btn btn-success fw-semibold px-4 rounded-3">
            Cetak / Simpan PDF (Landscape A4)
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary rounded-3">
            Tutup
        </button>
    </div>

    <div class="report-sheet">
        <div class="kop-surat d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                @if ($appLogoUrl)
                    <img src="{{ $appLogoUrl }}" alt="Logo" class="kop-logo">
                @else
                    <div class="kop-logo d-flex align-items-center justify-content-center text-white fw-bold" style="background: #1e56a8; font-size: 1.2rem; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                        RT
                    </div>
                @endif
                <div>
                    <div class="fw-bold fs-5 mb-0">{{ strtoupper($institutionName) }}</div>
                    <div class="text-muted small">{{ $institutionSubtitle }} — Rekapitulasi Inventaris Barang Rumah Tangga</div>
                </div>
            </div>
            <div class="text-end small text-muted">
                <div><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                <div>
                    <strong>Filter:</strong>
                    {{ $kategori ?: 'Semua Kategori' }} • {{ $kondisi ?: 'Semua Kondisi' }}
                </div>
            </div>
        </div>

        <table class="table table-bordered table-sm table-report align-middle mb-3">
            <thead>
                <tr>
                    <th style="width: 34px;">No</th>
                    <th style="width: 100px;">Kode</th>
                    <th>Nama Barang</th>
                    <th style="width: 115px;">Kategori</th>
                    <th style="width: 72px;">Jumlah</th>
                    <th>Lokasi / Ruangan</th>
                    <th style="width: 105px;">Kondisi</th>
                    <th style="width: 82px;">Tgl Catat</th>
                    <th>Catatan</th>
                    <th style="width: 115px;">Pencatat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $idx => $item)
                    @php
                        $kClass = match ($item->kondisi) {
                            'Baik' => 'badge-baik',
                            'Perlu Perbaikan' => 'badge-perbaikan',
                            default => 'badge-rusak',
                        };
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center font-monospace">{{ $item->kode_barang }}</td>
                        <td class="fw-semibold">{{ $item->nama_barang }}</td>
                        <td class="text-center">{{ $item->kategori }}</td>
                        <td class="text-center text-nowrap">{{ $item->jumlah }} {{ $item->satuan }}</td>
                        <td>{{ $item->lokasi_ruangan }}</td>
                        <td class="text-center fw-bold {{ $kClass }}">{{ $item->kondisi }}</td>
                        <td class="text-center text-nowrap">{{ $item->tanggal_catat?->format('d/m/Y') }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                        <td>{{ $item->pencatat?->name ?? 'Sistem' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-3 text-muted">Tidak ada data barang untuk dicetak.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="4" class="text-end">TOTAL KESELURUHAN ({{ $barangs->count() }} Jenis Barang)</td>
                    <td class="text-center">{{ $totalUnit }} Unit</td>
                    <td colspan="5"></td>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-end mt-4 pt-2">
            <div class="text-center small" style="min-width: 220px;">
                <div>Dicetak oleh,</div>
                <div style="height: 52px;"></div>
                <div class="fw-bold border-top pt-1">{{ auth()->user()->name }}</div>
                <div class="text-muted">{{ auth()->user()->jabatan ?: auth()->user()->role_label }}</div>
            </div>
        </div>
    </div>
</body>
</html>
