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

    <section class="card page-card" aria-label="Daftar jadwal imunisasi per kategori">
        <div class="card-header bg-white border-0 pt-3 px-3 px-lg-4">
            <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-auto">
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ $tab === 'balita' ? 'active fw-semibold' : '' }}" href="{{ route('immunization-timelines.index', ['tab' => 'balita']) }}">
                        Imunisasi Balita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ $tab === 'ibu' ? 'active fw-semibold' : '' }}" href="{{ route('immunization-timelines.index', ['tab' => 'ibu']) }}">
                        Imunisasi Ibu Hamil
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body p-3 p-lg-4">
            <form method="GET" class="row g-2 align-items-end mb-4">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-12 col-md">
                    <label for="immunization-search" class="form-label">Cari profil</label>
                    <input type="search" id="immunization-search" name="search" value="{{ $search }}" class="form-control" placeholder="{{ $tab === 'balita' ? 'Nama balita' : 'Nama ibu hamil' }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="immunization-sort" class="form-label">Urutkan</label>
                    <select id="immunization-sort" name="sort" class="form-select">
                        <option value="nama" @selected($sort === 'nama')>Nama</option>
                        <option value="tanggal" @selected($sort === 'tanggal')>Tanggal jadwal</option>
                    </select>
                </div>
                <div class="col-6 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-gizimoo">Terapkan</button>
                    @if ($search !== '' || $sort !== 'nama')
                        <a href="{{ route('immunization-timelines.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Profil</th>
                            <th>Jumlah jadwal</th>
                            <th>Sudah diberikan</th>
                            <th>Terlewat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($tab === 'balita')
                            @forelse ($balitaProfiles as $balita)
                                <tr>
                                    <td><div class="fw-semibold">{{ $balita->nama_anak }}</div></td>
                                    <td>{{ $balita->immunizations_count }}</td>
                                    <td>{{ $balita->completed_immunizations_count }}</td>
                                    <td>{{ $balita->overdue_immunizations_count }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('immunization-timelines.child', $balita) }}" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada profil balita dengan jadwal imunisasi.</td></tr>
                            @endforelse
                        @else
                            @forelse ($ibuProfiles as $ibuHamil)
                                <tr>
                                    <td><div class="fw-semibold">{{ $ibuHamil->nama_ibu }}</div></td>
                                    <td>{{ $ibuHamil->immunizations_count }}</td>
                                    <td>{{ $ibuHamil->completed_immunizations_count }}</td>
                                    <td>{{ $ibuHamil->overdue_immunizations_count }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('immunization-timelines.mother', $ibuHamil) }}" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada profil ibu hamil dengan jadwal imunisasi.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ ($tab === 'balita' ? $balitaProfiles : $ibuProfiles)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>

    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('reminders.index', ['tab' => 'balita']) }}" class="btn btn-outline-success">Pengingat Balita</a>
        <a href="{{ route('reminders.index', ['tab' => 'ibu']) }}" class="btn btn-outline-danger">Pengingat Ibu Hamil</a>
        <a href="{{ route('monitoring.immunizations') }}" class="btn btn-outline-secondary">Riwayat Pemantauan</a>
    </div>

    <div class="alert alert-info mt-4 mb-0" role="note">
        Data jadwal dan riwayat imunisasi yang ditampilkan merupakan data simulasi untuk keperluan demonstrasi dan pengujian sistem.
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
