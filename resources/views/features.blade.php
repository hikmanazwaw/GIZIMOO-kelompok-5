@extends('layouts.app')

@section('title', 'Fitur Unggulan GiziMoo')

@section('content')
    <section class="card page-card mb-4 overflow-hidden" aria-labelledby="features-title">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="badge rounded-pill text-bg-success mb-3">Fitur GiziMoo</span>
                    <h1 id="features-title" class="display-6 fw-bold">
                        Fitur Unggulan <span class="text-gizimoo">GiziMoo</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Kenali berbagai fitur GiziMoo yang dirancang untuk membantu kader Posyandu dalam mengelola data,
                        memantau kesehatan ibu dan anak, serta meningkatkan efektivitas pelayanan Posyandu.
                    </p>
                    <a class="btn btn-gizimoo" href="#feature-list">
                        Jelajahi Fitur <i class="bi bi-arrow-down ms-1" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="col-lg-5">
                    <div class="bg-success-subtle rounded-4 p-4 p-md-5 text-center" role="img" aria-label="Ilustrasi pemantauan kesehatan ibu dan anak">
                        <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
                            <span class="rounded-circle bg-white text-gizimoo d-inline-flex align-items-center justify-content-center shadow-sm p-4">
                                <i class="bi bi-person-heart fs-2" aria-hidden="true"></i>
                            </span>
                            <i class="bi bi-plus-lg text-success fs-4" aria-hidden="true"></i>
                            <span class="rounded-circle bg-white text-gizimoo d-inline-flex align-items-center justify-content-center shadow-sm p-4">
                                <i class="bi bi-emoji-smile fs-2" aria-hidden="true"></i>
                            </span>
                        </div>
                        <p class="h5 fw-bold mb-1">Ibu, anak, dan Posyandu</p>
                        <p class="text-secondary mb-0">Catatan layanan dalam satu sistem informasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="feature-list" class="mb-5" aria-labelledby="feature-list-title">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light border text-gizimoo mb-2">Fitur utama</span>
                <h2 id="feature-list-title" class="h2 fw-bold">Dukungan untuk kegiatan Posyandu</h2>
                <p class="text-secondary mb-0">
                    Informasi berikut membedakan kemampuan yang sudah tersedia dari pengembangan yang belum tersedia di dashboard.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                                <i class="bi bi-people fs-4"></i>
                            </span>
                            <h3 class="h4 mb-0">Manajemen Data Peserta</h3>
                        </div>
                        <p class="text-secondary">
                            Membantu kader mengelola informasi peserta secara terstruktur sehingga data balita dan ibu hamil lebih mudah diakses dan diperbarui.
                        </p>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Pengelolaan data balita dan ibu hamil.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Penyimpanan informasi identitas peserta.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Pencarian dan penyaringan data pada daftar peserta.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Akses ke catatan pemeriksaan dan imunisasi terkait.</li>
                        </ul>
                    </div>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                                <i class="bi bi-heart-pulse fs-4"></i>
                            </span>
                            <h3 class="h4 mb-0">Pemantauan Gizi</h3>
                        </div>
                        <p class="text-secondary">
                            Mendukung pencatatan hasil pemeriksaan balita dan ibu hamil agar riwayat pemantauan dapat ditinjau kembali.
                        </p>
                        <ul class="list-unstyled d-grid gap-2 mb-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Pencatatan hasil pemeriksaan gizi balita dan ibu hamil.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Penyimpanan riwayat pemeriksaan.</li>
                        </ul>
                        <div class="alert alert-light border mb-0" role="note">
                            Kalkulasi indikator pertumbuhan, kurva pertumbuhan, dan deteksi dini belum tersedia di dashboard saat ini.
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                                <i class="bi bi-shield-plus fs-4"></i>
                            </span>
                            <h3 class="h4 mb-0">Manajemen Imunisasi</h3>
                        </div>
                        <p class="text-secondary">
                            Membantu kader mencatat riwayat dan mengelola jadwal imunisasi agar status pemberian lebih mudah dipantau.
                        </p>
                        <ul class="list-unstyled d-grid gap-2 mb-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Pencatatan imunisasi balita dan ibu hamil.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Pengelolaan tanggal jadwal dan status pemberian.</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2" aria-hidden="true"></i>Riwayat pemberian imunisasi.</li>
                        </ul>
                        <div class="alert alert-success border mb-0" role="note">
                            Kelola jadwal, pengingat sebelum pelaksanaan, status, dan riwayat imunisasi dari
                            <a href="{{ route('reminders.index') }}" class="alert-link">halaman Pengingat</a>.
                            Jadwal vaksinasi ibu mengikuti rekomendasi tenaga kesehatan.
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="rounded-circle bg-success-subtle text-gizimoo p-3" aria-hidden="true">
                                <i class="bi bi-bar-chart-line fs-4"></i>
                            </span>
                            <h3 class="h4 mb-0">Dashboard dan Pelaporan Posyandu</h3>
                        </div>
                        <span class="badge rounded-pill text-bg-secondary mb-3">Belum tersedia di dashboard</span>
                        <p class="text-secondary">
                            Dashboard ringkasan dan ekspor laporan belum tersedia. Daftar berikut merupakan kemampuan yang belum dapat digunakan saat ini:
                        </p>
                        <ul class="list-unstyled d-grid gap-2 mb-0 text-secondary">
                            <li><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Ringkasan jumlah peserta.</li>
                            <li><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Rekapitulasi pemeriksaan gizi dan imunisasi.</li>
                            <li><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Pemantauan aktivitas pelayanan Posyandu.</li>
                            <li><i class="bi bi-clock-history me-2" aria-hidden="true"></i>Penyaringan laporan berdasarkan periode dan ekspor laporan.</li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="advantages-title">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light border text-gizimoo mb-2">Nilai unggul</span>
                <h2 id="advantages-title" class="h2 fw-bold">Dibuat untuk mendukung layanan yang lebih teratur</h2>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-diagram-3 text-gizimoo fs-4" aria-hidden="true"></i><span class="fw-semibold">Pengelolaan data yang terintegrasi</span>
                </div></div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-heart-pulse text-gizimoo fs-4" aria-hidden="true"></i><span class="fw-semibold">Catatan kesehatan ibu dan anak</span>
                </div></div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-graph-up text-secondary fs-4" aria-hidden="true"></i><span class="fw-semibold">Visualisasi pertumbuhan <small class="d-block text-secondary fw-normal">Belum tersedia di dashboard</small></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-clipboard2-check text-gizimoo fs-4" aria-hidden="true"></i><span class="fw-semibold">Riwayat pemeriksaan terdokumentasi</span>
                </div></div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-calendar2-check text-gizimoo fs-4" aria-hidden="true"></i><span class="fw-semibold">Pengelolaan jadwal imunisasi</span>
                </div></div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card page-card h-100"><div class="card-body d-flex gap-3 align-items-center p-4">
                    <i class="bi bi-file-earmark-bar-graph text-secondary fs-4" aria-hidden="true"></i><span class="fw-semibold">Rekapitulasi data yang efisien <small class="d-block text-secondary fw-normal">Belum tersedia di dashboard</small></span>
                </div></div>
            </div>
        </div>
    </section>

    <section class="card page-card bg-success-subtle border-0" aria-labelledby="features-cta-title">
        <div class="card-body text-center p-4 p-md-5">
            <h2 id="features-cta-title" class="h2 fw-bold">Mulai Kenali Kemudahan Layanan GiziMoo</h2>
            <div class="col-lg-8 mx-auto">
                <p class="text-secondary mb-4">
                    Jelajahi layanan dan sistem informasi yang mendukung pengelolaan serta pemantauan kesehatan ibu dan anak di Posyandu.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a class="btn btn-gizimoo" href="{{ url('/#services') }}">
                        Lihat Layanan <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold" href="{{ Route::has('login') ? route('login') : url('/login') }}">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-top mt-5 pt-4 pb-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-secondary small">
            <a class="navbar-brand fw-bold text-decoration-none" href="{{ url('/') }}">GIZIMOO</a>
            <span>© {{ date('Y') }} GIZIMOO. Bersama Posyandu, dampingi ibu dan anak.</span>
            <span class="text-center">Informasi ini mendukung, bukan menggantikan, pemeriksaan tenaga kesehatan.</span>
        </div>
    </footer>
@endsection