@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="card-simrt p-5 text-center mx-auto my-4" style="max-width: 540px;">
        <div class="mb-3 text-danger">
            <i class="bi bi-shield-exclamation" style="font-size: 3.5rem;"></i>
        </div>
        <h1 class="h4 fw-bold mb-2">Akses Dibatasi (403)</h1>
        <p class="text-muted small mb-4">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan tindakan ini.' }}
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-simrt rounded-3 px-4">
            <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
