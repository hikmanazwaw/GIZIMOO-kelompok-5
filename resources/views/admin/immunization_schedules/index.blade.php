@extends('layouts.app')

@section('title', 'Konfigurasi Jadwal Imunisasi')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-3 mb-4">
        <div>
            <a href="{{ route('immunization-timelines.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Jadwal Imunisasi
            </a>
            <h1 class="h2 mt-3 mb-1">Konfigurasi Jadwal Balita</h1>
            <p class="text-secondary mb-0">Kelola versi, sumber, cakupan wilayah, dan status aturan. Jadwal Td ibu tidak dikelola di halaman ini.</p>
        </div>
        <a href="{{ route('immunization-schedules.create') }}" class="btn btn-gizimoo">
            <i class="bi bi-plus-lg me-1"></i> Tambah Aturan
        </a>
    </div>

    <div class="card page-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Vaksin / dosis</th>
                            <th>Usia acuan</th>
                            <th>Wilayah</th>
                            <th>Versi dan sumber</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $schedule->record_name }}</div>
                                    <div class="small text-secondary">{{ $schedule->immunizationType->name }} · Dosis {{ $schedule->dose }}</div>
                                </td>
                                <td>{{ $schedule->age_value }} {{ $schedule->age_unit }}</td>
                                <td>{{ $schedule->region }}</td>
                                <td>
                                    <div>{{ $schedule->guideline_version }}</div>
                                    <a href="{{ $schedule->source_url }}" target="_blank" rel="noopener noreferrer" class="small">{{ $schedule->source_title }}</a>
                                </td>
                                <td>
                                    @if ($schedule->is_active)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                    @endif
                                    @if ($schedule->condition_note)
                                        <div class="small text-secondary mt-1">{{ $schedule->condition_note }}</div>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('immunization-schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada konfigurasi jadwal imunisasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $schedules->links() }}</div>
@endsection
