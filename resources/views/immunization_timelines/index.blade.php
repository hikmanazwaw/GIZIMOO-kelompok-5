@extends('layouts.app')

@section('title', 'Jadwal Imunisasi')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Jadwal Imunisasi</h1>
        <p class="text-secondary mb-0">Kelola jadwal dan riwayat imunisasi agar pemberian vaksin dapat dipantau secara teratur.</p>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['label' => 'Catatan Imunisasi Balita', 'value' => $statistics['child_records'], 'icon' => 'bi-person-hearts', 'color' => 'success'],
            ['label' => 'Catatan Imunisasi Ibu', 'value' => $statistics['mother_records'], 'icon' => 'bi-heart-pulse', 'color' => 'danger'],
            ['label' => 'Jadwal Akan Datang', 'value' => $statistics['upcoming'], 'icon' => 'bi-calendar2-check', 'color' => 'primary'],
            ['label' => 'Sudah Diberikan', 'value' => $statistics['completed'], 'icon' => 'bi-check-circle', 'color' => 'success'],
            ['label' => 'Perlu Tindak Lanjut', 'value' => $statistics['follow_up'], 'icon' => 'bi-exclamation-circle', 'color' => 'warning'],
        ] as $statistic)
            <div class="col-6 col-xl">
                <article class="card page-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-circle bg-{{ $statistic['color'] }}-subtle text-{{ $statistic['color'] }} p-3">
                                <i class="bi {{ $statistic['icon'] }} fs-5" aria-hidden="true"></i>
                            </span>
                            <div>
                                <div class="small text-secondary">{{ $statistic['label'] }}</div>
                                <div class="h3 mb-0">{{ $statistic['value'] }}</div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <article class="card page-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle bg-success-subtle text-success p-3">
                            <i class="bi bi-person-hearts fs-3" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h4">Imunisasi Balita</h2>
                            <p class="text-secondary">Pantau jadwal vaksinasi berdasarkan usia balita, konfigurasi jadwal, dan riwayat yang tercatat.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('balita.index') }}" class="btn btn-gizimoo">Pilih Profil Balita</a>
                        <a href="{{ route('monitoring.immunizations', ['category' => 'balita']) }}" class="btn btn-outline-secondary">Riwayat Balita</a>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-lg-6">
            <article class="card page-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle bg-danger-subtle text-danger p-3">
                            <i class="bi bi-heart-pulse fs-3" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h2 class="h4">Imunisasi Ibu Hamil</h2>
                            <p class="text-secondary">Lihat riwayat Td/tetanus dan hasil skrining. Tanggal tindak lanjut hanya dicatat setelah diverifikasi tenaga kesehatan.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('ibu-hamils.index') }}" class="btn btn-gizimoo">Pilih Profil Ibu</a>
                        <a href="{{ route('monitoring.immunizations', ['category' => 'ibu']) }}" class="btn btn-outline-secondary">Riwayat Ibu</a>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <div class="alert alert-info mt-4 mb-0" role="note">
        Jadwal balita mengikuti konfigurasi yang mencantumkan sumber dan versi. Jadwal Td ibu tidak dibuat otomatis; silakan konfirmasi dengan bidan.
    </div>

    @can('viewAny', App\Models\ImmunizationSchedule::class)
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-5">
            <div>
                <h2 class="h4 mb-1">Konfigurasi Jadwal</h2>
                <p class="text-secondary mb-0">Kelola versi dan cakupan jadwal imunisasi balita.</p>
            </div>
            <a href="{{ route('immunization-schedules.index') }}" class="btn btn-outline-success">Kelola Konfigurasi</a>
        </div>
    @endcan
@endsection
