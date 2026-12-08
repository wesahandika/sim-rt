<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Aset {{ $barang->kode_barang }} — SIM-RT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 2rem 1rem;
        }
        .label-card {
            max-width: 440px;
            margin: 0 auto;
            background: #ffffff;
            border: 2px solid #0f172a;
            border-radius: 12px;
            overflow: hidden;
        }
        .label-header {
            background: #1e56a8;
            color: #ffffff;
            padding: 0.75rem 1rem;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .label-card {
                box-shadow: none !important;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="text-center mb-3 no-print">
        <button onclick="window.print()" class="btn btn-success fw-semibold px-4 rounded-3 me-2">
            Cetak Label Ini
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary rounded-3">
            Tutup
        </button>
    </div>

    <div class="label-card shadow-sm">
        <div class="label-header d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                @if (!empty($appLogoUrl))
                    <img src="{{ $appLogoUrl }}" alt="Logo" style="width: 36px; height: 36px; object-fit: contain; background: #fff; border-radius: 8px; padding: 2px;">
                @endif
                <div>
                    <div class="fw-bold" style="font-size: 0.92rem;">{{ strtoupper($institutionName) }}</div>
                    <div style="font-size: 0.72rem; opacity: 0.9;">{{ $institutionSubtitle }} • Aset Rumah Tangga</div>
                </div>
            </div>
            <span class="badge bg-light text-dark">{{ $barang->kategori }}</span>
        </div>
        <div class="p-3">
            <div class="border rounded-2 bg-light p-2 mb-3 d-flex align-items-center justify-content-between gap-3">
                <div class="flex-grow-1 text-center">
                    <div class="text-muted" style="font-size: 0.7rem; letter-spacing: 0.08em;">KODE BARANG</div>
                    <div class="fw-bold font-monospace fs-4 text-dark">{{ $barang->kode_barang }}</div>
                    <div class="text-muted" style="font-size: 0.68rem;">Pindai QR untuk cek detail aset</div>
                </div>
                <div id="assetQrCode" class="bg-white p-1 border rounded-2 flex-shrink-0" aria-label="QR Code {{ $barang->kode_barang }}"></div>
            </div>

            <table class="table table-sm table-borderless mb-0 small">
                <tr>
                    <td class="text-muted" style="width: 34%;">Nama Barang</td>
                    <td class="fw-bold text-dark">: {{ $barang->nama_barang }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Lokasi</td>
                    <td class="fw-semibold">: {{ $barang->lokasi_ruangan }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Jumlah</td>
                    <td>: {{ $barang->jumlah }} {{ $barang->satuan }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Kondisi</td>
                    <td>: <strong>{{ $barang->kondisi }}</strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Tgl Dicatat</td>
                    <td>: {{ $barang->tanggal_catat?->translatedFormat('d F Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        if (window.QRCode) {
            new QRCode(document.getElementById('assetQrCode'), {
                text: @json($barang->kode_barang),
                width: 82,
                height: 82,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    </script>
</body>
</html>
