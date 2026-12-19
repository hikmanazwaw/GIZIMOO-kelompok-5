@extends('layouts.app')

@section('title', 'Pemantauan Kesehatan Ibu dan Anak')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-success mb-2">Dashboard Posyandu</p>
            <h1 class="h2 mb-1">Pemantauan Kesehatan Ibu dan Anak</h1>
            <p class="text-secondary mb-0">Pantau kondisi kesehatan ibu hamil dan perkembangan pertumbuhan balita melalui pencatatan Posyandu secara terstruktur dan berkala.</p>
        </div>
        <a href="{{ route('monitoring.immunizations') }}" class="btn btn-gizimoo">
            <i class="bi bi-shield-check me-1"></i> Riwayat Imunisasi
        </a>
    </div>

    <div class="alert alert-success border-0 rounded-4" role="note">
        <i class="bi bi-info-circle me-1"></i>
        Ringkasan ini membantu pemantauan berkala dan bukan diagnosis medis. Interpretasi kondisi tetap dilakukan tenaga kesehatan.
    </div>

    <section class="mb-4" aria-label="Kategori pemantauan">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <a href="{{ route('ibu-hamils.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <span class="rounded-4 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center fs-3 flex-shrink-0" style="width: 3.5rem; height: 3.5rem">
                            <i class="bi bi-heart-pulse" aria-hidden="true"></i>
                        </span>
                        <span>
                            <span class="d-block fw-bold fs-5">Pemantauan Ibu Hamil</span>
                            <span class="d-block text-secondary">Pantau kondisi kesehatan dan status gizi ibu selama masa kehamilan.</span>
                            <span class="d-inline-block text-success fw-semibold mt-2">Lihat Pemantauan <i class="bi bi-arrow-right"></i></span>
                        </span>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="{{ route('balita.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body d-flex align-items-center gap-3 p-4">
                        <span class="rounded-4 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center fs-3 flex-shrink-0" style="width: 3.5rem; height: 3.5rem">
                            <i class="bi bi-emoji-smile" aria-hidden="true"></i>
                        </span>
                        <span>
                            <span class="d-block fw-bold fs-5">Pemantauan Balita</span>
                            <span class="d-block text-secondary">Pantau perkembangan pertumbuhan balita melalui pencatatan berkala.</span>
                            <span class="d-inline-block text-success fw-semibold mt-2">Lihat Pemantauan <i class="bi bi-arrow-right"></i></span>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan pemantauan">
        <div class="row g-3">
            @foreach ($statistics as $statistic)
                <div class="col-12 col-sm-6 col-xl-3">
                    <a href="{{ route($statistic['route']) }}" class="card page-card h-100 text-decoration-none text-reset">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="rounded-4 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center fs-4 flex-shrink-0" style="width: 3.25rem; height: 3.25rem">
                                <i class="bi {{ $statistic['icon'] }}" aria-hidden="true"></i>
                            </span>
                            <span>
                                <span class="d-block text-secondary small">{{ $statistic['label'] }}</span>
                                <span class="d-block fs-3 fw-bold text-gizimoo">{{ number_format($statistic['count'], 0, ',', '.') }}</span>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mt-5" aria-labelledby="monitoring-modules-title">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1" id="monitoring-modules-title">Kelola pemantauan</h2>
                <p class="text-secondary mb-0">Pilih data yang ingin dilihat atau diperbarui.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('balita.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-emoji-smile"></i></div>
                        <h3 class="h5">Profil balita</h3>
                        <p class="text-secondary mb-0">Lihat identitas, catatan gizi, dan riwayat imunisasi anak.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('ibu-hamils.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-person-heart"></i></div>
                        <h3 class="h5">Profil ibu hamil</h3>
                        <p class="text-secondary mb-0">Pantau usia kehamilan dan buka riwayat pemeriksaan ibu.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('growth-records.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                        <h3 class="h5">Catatan gizi balita</h3>
                        <p class="text-secondary mb-0">Cari, filter, dan kelola hasil pemantauan tumbuh kembang.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('ibu-growth-records.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-heart-pulse"></i></div>
                        <h3 class="h5">Catatan gizi ibu</h3>
                        <p class="text-secondary mb-0">Pantau berat badan, LiLA, TTD, dan catatan pemeriksaan.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('monitoring.immunizations') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-shield-check"></i></div>
                        <h3 class="h5">Riwayat imunisasi</h3>
                        <p class="text-secondary mb-0">Lihat riwayat balita dan ibu pada daftar terpisah.</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('bidans.index') }}" class="card page-card h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="text-success fs-4 mb-3"><i class="bi bi-person-vcard"></i></div>
                        <h3 class="h5">Data bidan</h3>
                        <p class="text-secondary mb-0">Lihat informasi kontak, tempat, dan jadwal praktik bidan.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
