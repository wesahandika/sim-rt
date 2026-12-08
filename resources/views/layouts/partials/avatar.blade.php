@php
    $avU = $u ?? auth()->user();
    $avSize = $size ?? 36;
    $avBg = $avU->isSuperAdmin()
        ? 'linear-gradient(135deg, #7c3aed, #db2777)'
        : ($avU->isAdmin() ? 'linear-gradient(135deg, #2f6fc4, #0e9f8e)' : '#0e9f8e');
@endphp
@if ($avU->foto_profil_url)
    <img src="{{ $avU->foto_profil_url }}" alt="Foto {{ $avU->name }}" class="rounded-circle flex-shrink-0" style="width: {{ $avSize }}px; height: {{ $avSize }}px; object-fit: cover; border: 2px solid rgba(255, 255, 255, 0.4);">
@else
    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: {{ $avSize }}px; height: {{ $avSize }}px; background: {{ $avBg }}; font-size: {{ round($avSize * 0.38) }}px;">
        {{ strtoupper(substr($avU->name, 0, 1)) }}
    </span>
@endif
