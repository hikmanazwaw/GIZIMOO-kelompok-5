@php
    $active = $active ?? '';
@endphp

<aside class="card page-card h-100 d-none d-lg-block">
    <div class="card-body p-3">
        <div class="px-2 py-3 mb-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white me-2" style="width: 2.25rem; height: 2.25rem">
                <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
            </span>
            <span class="fw-bold">Konsultasi Online</span>
        </div>
        <nav class="nav nav-pills flex-column gap-1" aria-label="Navigasi Konsultasi Online">
            <a class="nav-link {{ $active === 'home' ? 'active' : '' }}" href="{{ route('consultations.online') }}"><i class="bi bi-house me-2" aria-hidden="true"></i>Beranda Chat</a>
            <a class="nav-link {{ $active === 'midwives' ? 'active' : '' }}" href="{{ route('consultations.online.midwives') }}"><i class="bi bi-person-badge me-2" aria-hidden="true"></i>Daftar Bidan</a>
            <a class="nav-link {{ $active === 'messages' ? 'active' : '' }}" href="{{ route('consultations.online.messages') }}"><i class="bi bi-chat-left-text me-2" aria-hidden="true"></i>Pesan</a>
            <a class="nav-link {{ $active === 'history' ? 'active' : '' }}" href="{{ route('consultations.online.history') }}"><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Riwayat Chat</a>
            <hr>
            <a class="nav-link text-success" href="{{ route('consultations.index') }}"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali ke Layanan Konsultasi</a>
        </nav>
    </div>
</aside>

<nav class="navbar fixed-bottom bg-white border-top d-lg-none justify-content-around px-1 py-2" aria-label="Navigasi Konsultasi Online">
    <a class="nav-link text-center px-1 {{ $active === 'home' ? 'text-primary' : 'text-secondary' }}" href="{{ route('consultations.online') }}"><i class="bi bi-house d-block fs-5"></i><small>Beranda</small></a>
    <a class="nav-link text-center px-1 {{ $active === 'midwives' ? 'text-primary' : 'text-secondary' }}" href="{{ route('consultations.online.midwives') }}"><i class="bi bi-person-badge d-block fs-5"></i><small>Bidan</small></a>
    <a class="nav-link text-center px-1 {{ $active === 'messages' ? 'text-primary' : 'text-secondary' }}" href="{{ route('consultations.online.messages') }}"><i class="bi bi-chat-left-text d-block fs-5"></i><small>Pesan</small></a>
    <a class="nav-link text-center px-1 {{ $active === 'history' ? 'text-primary' : 'text-secondary' }}" href="{{ route('consultations.online.history') }}"><i class="bi bi-clock-history d-block fs-5"></i><small>Riwayat</small></a>
</nav>
