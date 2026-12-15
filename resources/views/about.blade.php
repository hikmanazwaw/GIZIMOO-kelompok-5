@extends('layouts.app')

@section('title', 'Tentang GIZIMOO')

@section('content')
    <section class="card page-card mb-4" aria-labelledby="about-title">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge rounded-pill text-bg-success mb-3">Tentang GIZIMOO</span>
                    <h1 id="about-title" class="display-6 fw-bold">
                        Pantau tumbuh kembang.
                        <span class="text-gizimoo">Lebih tenang setiap hari.</span>
                    </h1>
                    <p class="lead text-secondary mb-0">
                        GIZIMOO adalah teman sehat ibu dan si kecil yang membantu keluarga tetap dekat dengan
                        pemantauan kesehatan serta layanan Posyandu.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="rounded-4 bg-success-subtle p-4">
                        <p class="small fw-semibold text-uppercase text-gizimoo mb-2">Tagline GIZIMOO</p>
                        <p class="h3 fw-bold mb-2">Teman sehat ibu &amp; si kecil.</p>
                        <p class="text-secondary mb-0">
                            Mendampingi keluarga menjaga kesehatan ibu dan mendukung tumbuh kembang anak.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <section class="col-lg-6" aria-labelledby="introduction-title">
            <div class="card page-card h-100">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                            <i class="bi bi-heart-pulse fs-4"></i>
                        </span>
                        <h2 id="introduction-title" class="h3 mb-0">Pengenalan Sistem</h2>
                    </div>
                    <p class="text-secondary mb-0">
                        GIZIMOO merupakan sistem pendamping kesehatan keluarga yang menghubungkan ibu hamil,
                        orang tua balita, kader, Posyandu, dan bidan desa. Melalui satu tempat, keluarga dapat
                        mencatat dan mengikuti pemantauan status gizi ibu serta perkembangan balita, sekaligus
                        memperoleh informasi jadwal dan layanan kesehatan.
                    </p>
                </div>
            </div>
        </section>

        <section class="col-lg-6" aria-labelledby="purpose-title">
            <div class="card page-card h-100">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                            <i class="bi bi-bullseye fs-4"></i>
                        </span>
                        <h2 id="purpose-title" class="h3 mb-0">Tujuan Sistem</h2>
                    </div>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1" aria-hidden="true"></i>
                            <span>Memudahkan pencatatan dan pemantauan kesehatan ibu serta tumbuh kembang balita.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1" aria-hidden="true"></i>
                            <span>Membantu keluarga mengingat jadwal penting, termasuk imunisasi dan layanan Posyandu.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1" aria-hidden="true"></i>
                            <span>Mendukung komunikasi dan tindak lanjut antara keluarga, kader, serta bidan desa.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('balita.index') }}" class="btn btn-gizimoo">
            <i class="bi bi-people me-1" aria-hidden="true"></i> Lihat Profil Balita
        </a>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
    </div>
@endsection