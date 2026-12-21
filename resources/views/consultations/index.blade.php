@extends('layouts.app')

@section('title', 'Pilihan Konsultasi')

@section('content')
    <section class="text-center mb-5">
        <p class="text-uppercase small fw-bold text-success mb-2">Layanan GIZIMOO</p>
        <h1 class="h2 mb-2">Pilih Jenis Konsultasi</h1>
        <p class="text-secondary mb-0">Pilih layanan sesuai kebutuhan. Konsultasi offline dan online memiliki alur yang terpisah.</p>
    </section>

    <section class="row g-4" aria-label="Pilihan layanan konsultasi">
        <div class="col-12 col-md-6">
            <article class="card page-card h-100 border-top border-4 border-success">
                <div class="card-body p-4 p-lg-5">
                    <span class="rounded-4 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center fs-2 mb-4" style="width: 4.5rem; height: 4.5rem">
                        <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                    </span>
                    <h2 class="h3">Konsultasi Offline</h2>
                    <p class="text-secondary">Ajukan jadwal pertemuan langsung atau telepon terjadwal dengan bidan. Tersedia informasi lokasi, jadwal praktik, status pengajuan, dan riwayat kunjungan.</p>
                    <a href="{{ route('consultations.offline') }}" class="btn btn-outline-success">
                        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Buka Konsultasi Offline
                    </a>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-6">
            <article class="card page-card h-100 border-top border-4 border-primary">
                <div class="card-body p-4 p-lg-5">
                    <span class="rounded-4 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center fs-2 mb-4" style="width: 4.5rem; height: 4.5rem">
                        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                    </span>
                    <h2 class="h3">Konsultasi Online</h2>
                    <p class="text-secondary">Pilih bidan, mulai percakapan chat pribadi, kirim pesan, dan lihat riwayat percakapan yang tersimpan.</p>
                    <a href="{{ route('consultations.online') }}" class="btn btn-primary">
                        <i class="bi bi-chat-left-text me-1" aria-hidden="true"></i> Buka Konsultasi Online
                    </a>
                </div>
            </article>
        </div>
    </section>

    @if (($notifications ?? collect())->isNotEmpty())
        <section class="alert alert-info border-0 rounded-4 mt-4" aria-label="Notifikasi konsultasi">
            @foreach ($notifications as $notification)
                <div>
                    {{ $notification->data['title'] ?? 'Pembaruan konsultasi' }}
                    @if (isset($notification->data['consultation_id']))
                        <a href="{{ route('consultations.show', $notification->data['consultation_id']) }}" class="alert-link">Buka percakapan</a>
                    @endif
                </div>
            @endforeach
        </section>
    @endif
@endsection
