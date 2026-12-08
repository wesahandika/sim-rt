@extends('layouts.app')

@section('title', 'Detail ' . $barang->nama_barang)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('barang.index') }}" class="btn-back-simrt mb-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Barang</span>
            </a>
            <h1 class="h4 fw-bold mt-1 mb-0">{{ $barang->nama_barang }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.label', $barang) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-printer me-1"></i> Cetak Label
            </a>
            @if (auth()->user()->canEditBarang($barang))
                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-simrt btn-sm rounded-3 px-3">
                    <i class="bi bi-pencil-square me-1"></i> Edit Barang
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card-simrt p-3 text-center">
                @if ($barang->foto_url)
                    <a href="{{ $barang->foto_url }}" target="_blank">
                        <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}" class="img-fluid rounded-3" style="max-height: 380px; object-fit: contain;">
                    </a>
                    <div class="mt-3">
                        <a href="{{ $barang->foto_url }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Buka Foto Ukuran Penuh
                        </a>
                    </div>
                @else
                    <div class="py-5 text-muted">
                        <i class="bi bi-image fs-1 opacity-50 d-block mb-2"></i>
                        <span class="small">Belum ada foto untuk barang ini</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-simrt p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-dark-subtle text-dark px-3 py-2">{{ $barang->kode_barang }}</span>
                    <span class="badge rounded-pill px-3 py-2 {{ $barang->kondisi_badge_class }}">
                        <i class="bi {{ $barang->kondisi_icon }} me-1"></i>{{ $barang->kondisi }}
                    </span>
                </div>

                <dl class="row mb-0 g-2">
                    <dt class="col-sm-4 text-muted small">Kategori</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $barang->kategori }}</dd>

                    <dt class="col-sm-4 text-muted small">Jumlah</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $barang->jumlah }} {{ $barang->satuan }}</dd>

                    <dt class="col-sm-4 text-muted small">Lokasi / Ruangan</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $barang->lokasi_ruangan }}</dd>

                    <dt class="col-sm-4 text-muted small">Tanggal Catat</dt>
                    <dd class="col-sm-8">{{ $barang->tanggal_catat?->translatedFormat('d F Y') }}</dd>

                    <dt class="col-sm-4 text-muted small">Catatan</dt>
                    <dd class="col-sm-8">{{ $barang->catatan ?: 'Tidak ada catatan tambahan.' }}</dd>

                    <dt class="col-sm-4 text-muted small">Dicatat Oleh</dt>
                    <dd class="col-sm-8">{{ $barang->pencatat?->name ?? 'Sistem' }}</dd>

                    <dt class="col-sm-4 text-muted small">Terakhir Diperbarui</dt>
                    <dd class="col-sm-8">{{ $barang->updated_at?->translatedFormat('d M Y, H:i') }} WIB</dd>
                </dl>
            </div>
        </div>
    </div>
@endsection
