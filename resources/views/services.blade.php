@extends('layouts.app')

@section('title', 'Layanan GiziMoo')

@section('content')
    <section class="card page-card mb-5 overflow-hidden" aria-labelledby="services-title">
        <div class="card-body p-4 p-md-5">
            <span class="badge rounded-pill text-bg-success mb-3">Layanan GiziMoo</span>
            <h1 id="services-title" class="display-6 fw-bold">Layanan Kesehatan Ibu dan Anak</h1>
            <p class="lead text-secondary mb-0">
                Temukan profil yang tersedia untuk pemantauan, jadwal imunisasi, dan layanan konsultasi bidan.
            </p>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="monitoring-services-title">
        <div class="mb-4">
            <span class="badge rounded-pill text-bg-light border text-gizimoo mb-2">Pemantauan</span>
            <h2 id="monitoring-services-title" class="h2 fw-bold">Pemantauan Kesehatan</h2>
            <p class="text-secondary mb-0">
                Profil hanya ditampilkan kepada pengunjung jika telah disetujui untuk publikasi.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-lg-5">
                        <span class="rounded-circle bg-success-subtle text-gizimoo p-3 d-inline-flex mb-3" aria-hidden="true">
                            <i class="bi bi-emoji-smile fs-4"></i>
                        </span>
                        <h3 class="h4">Profil Balita</h3>
                        <p class="text-secondary">
                            Lihat profil balita yang dipublikasikan, grafik pertumbuhan, catatan gizi, dan riwayat imunisasi.
                        </p>
                        <a href="{{ route('balita.index') }}" class="btn btn-gizimoo mt-2">
                            Lihat Profil Balita <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </div>

            <div class="col-md-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-lg-5">
                        <span class="rounded-circle bg-success-subtle text-gizimoo p-3 d-inline-flex mb-3" aria-hidden="true">
                            <i class="bi bi-person-heart fs-4"></i>
                        </span>
                        <h3 class="h4">Profil Ibu Hamil</h3>
                        <p class="text-secondary">
                            Lihat profil ibu hamil yang dipublikasikan, grafik pemantauan, catatan gizi, dan riwayat imunisasi.
                        </p>
                        <a href="{{ route('ibu-hamils.index') }}" class="btn btn-gizimoo mt-2">
                            Lihat Profil Ibu Hamil <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section aria-labelledby="other-services-title">
        <div class="mb-4">
            <span class="badge rounded-pill text-bg-light border text-gizimoo mb-2">Layanan lainnya</span>
            <h2 id="other-services-title" class="h2 fw-bold">Jadwal dan Konsultasi</h2>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-xl-3">
                <article class="card page-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5">Pemantauan</h3>
                        <p class="text-secondary">Ringkasan catatan kesehatan dan layanan yang tersedia.</p>
                        <a href="{{ route('monitoring.index') }}" class="btn btn-outline-success">Buka Pemantauan</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="card page-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5">Jadwal Imunisasi</h3>
                        <p class="text-secondary">Lihat jadwal acuan imunisasi balita dan ibu hamil.</p>
                        <a href="{{ route('immunization-timelines.index') }}" class="btn btn-outline-success">Lihat Jadwal</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="card page-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5">Pengingat</h3>
                        <p class="text-secondary">Periksa jadwal dan riwayat imunisasi yang tersedia.</p>
                        <a href="{{ route('reminders.index') }}" class="btn btn-outline-success">Buka Pengingat</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="card page-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5">Konsultasi Bidan</h3>
                        <p class="text-secondary">Temukan bidan, ajukan konsultasi, dan lanjutkan percakapan.</p>
                        <a href="{{ route('consultations.index') }}" class="btn btn-outline-success">Lihat Konsultasi</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
