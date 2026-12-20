@extends('layouts.app')

@section('title', 'Jadwal Imunisasi Balita')

@section('content')
    @php
        $profileLabel = $balita->nama_anak;
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('immunization-timelines.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Jadwal Imunisasi
            </a>
            <h1 class="h2 mt-3 mb-1">Imunisasi Balita</h1>
            <p class="text-secondary mb-0">Jadwal acuan berdasarkan usia dan riwayat yang tercatat. Riwayat yang belum cocok perlu diverifikasi.</p>
        </div>
        <a href="{{ route('balita.show', $balita) }}" class="btn btn-outline-secondary">Profil {{ $profileLabel }}</a>
    </div>

    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <h2 class="h5 mb-3">Identitas Balita</h2>
            <div class="row g-3">
                <div class="col-6 col-lg-3"><div class="small text-secondary">Nama</div><div class="fw-semibold">{{ $profileLabel }}</div></div>
                @auth
                    <div class="col-6 col-lg-3"><div class="small text-secondary">NIK</div><div class="fw-semibold">{{ $balita->nik_anak }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Tanggal lahir</div><div class="fw-semibold">{{ $balita->tanggal_lahir->translatedFormat('d F Y') }}</div></div>
                @endauth
                <div class="col-6 col-lg-3"><div class="small text-secondary">Usia</div><div class="fw-semibold">{{ $balita->umur }}</div></div>
                @auth
                <div class="col-6 col-lg-3"><div class="small text-secondary">Jenis kelamin</div><div class="fw-semibold">{{ $balita->jenis_kelamin }}</div></div>
                <div class="col-6 col-lg-3"><div class="small text-secondary">Posyandu</div><div class="fw-semibold">{{ $balita->posyandu?->name ?? 'Belum ditentukan' }}</div></div>
                @endauth
            </div>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="child-schedule-title">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-3">
            <div>
                <h2 class="h4 mb-1" id="child-schedule-title">Timeline Jadwal</h2>
                <p class="text-secondary mb-0">Jadwal masa lalu tanpa catatan ditandai untuk verifikasi, bukan dianggap otomatis terlewat.</p>
            </div>
            @can('create', App\Models\Immunization::class)
                <a href="{{ route('immunizations.create', ['balita_id' => $balita->id]) }}" class="btn btn-gizimoo">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Catatan
                </a>
            @endcan
        </div>

        <form method="GET" class="card page-card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="search" class="form-label">Cari vaksin</label>
                        <input id="search" name="search" value="{{ $search }}" class="form-control" placeholder="Nama vaksin atau jenis">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua status</option>
                            @foreach (['Belum Diberikan', 'Jadwal Akan Datang', 'Sudah Diberikan', 'Terlewat', 'Perlu Tindak Lanjut', 'Perlu Verifikasi Riwayat', 'Belum Dijadwalkan'] as $status)
                                <option value="{{ $status }}" @selected($statusFilter === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="from" class="form-label">Dari tanggal</label>
                        <input type="date" id="from" name="from" value="{{ $from?->format('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="to" class="form-label">Sampai tanggal</label>
                        <input type="date" id="to" name="to" value="{{ $to?->format('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-12 col-md-1 d-grid">
                        <button class="btn btn-gizimoo" type="submit">Cari</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Vaksin</th>
                                <th>Usia pemberian</th>
                                <th>Dosis</th>
                                <th>Rencana / tanggal aktual</th>
                                <th>Status</th>
                                <th>Fasilitas / catatan</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $item)
                                @php
                                    $badgeClass = match ($item->status) {
                                        'Sudah Diberikan' => 'success',
                                        'Jadwal Akan Datang' => 'primary',
                                        'Terlewat' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $item->schedule->record_name }}</div>
                                        <div class="small text-secondary">{{ $item->schedule->immunizationType->name }} · {{ $item->schedule->region }}</div>
                                    </td>
                                    <td>{{ $item->schedule->age_value }} {{ $item->schedule->age_unit }}</td>
                                    <td>{{ $item->schedule->dose }}</td>
                                    <td>
                                        <div>{{ $item->record?->tanggal_jadwal?->translatedFormat('d F Y') ?? $item->target_date->translatedFormat('d F Y') }}</div>
                                        @if ($item->record?->tanggal_pemberian)
                                            <div class="small text-secondary">Diberikan {{ $item->record->tanggal_pemberian->translatedFormat('d F Y') }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge text-bg-{{ $badgeClass }}">{{ $item->status }}</span></td>
                                    <td>@auth {{ $item->record?->lokasi_pemberian ?? $item->schedule->condition_note ?? 'Belum dicatat' }} @else — @endauth</td>
                                    <td class="text-end pe-3 text-nowrap">
                                        @if ($item->record)
                                            <a href="{{ route('immunizations.show', $item->record) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                            @can('update', $item->record)
                                                <a href="{{ route('immunizations.edit', $item->record) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                            @endcan
                                        @else
                                            @can('create', App\Models\Immunization::class)
                                                <a href="{{ route('immunizations.create', ['balita_id' => $balita->id, 'immunization_schedule_id' => $item->schedule->id]) }}" class="btn btn-sm btn-outline-success">Catat</a>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada jadwal yang cocok dengan filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="child-history-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h4 mb-1" id="child-history-title">Riwayat Imunisasi</h2>
                <p class="text-secondary mb-0">Seluruh catatan tersimpan, termasuk catatan lama yang belum ditautkan ke konfigurasi jadwal.</p>
            </div>
            <a href="{{ route('immunizations.index', auth()->guest() ? [] : ['search' => $balita->nama_anak]) }}" class="btn btn-outline-secondary">Semua Riwayat</a>
        </div>
        <div class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Vaksin</th>
                                <th>Dosis</th>
                                <th>Tanggal pemberian</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($balita->immunizations as $record)
                                <tr>
                                    <td class="ps-3">{{ $record->nama_imunisasi }}</td>
                                    <td>{{ $record->dosis ?: '-' }}</td>
                                    <td>{{ $record->tanggal_pemberian?->translatedFormat('d F Y') ?? '-' }}</td>
                                    <td>@auth {{ $record->lokasi_pemberian ?: '-' }} @else — @endauth</td>
                                    <td>
                                        @php
                                            $recordBadge = match ($record->status) {
                                                'Sudah Diberikan' => 'success',
                                                'Terjadwal' => 'primary',
                                                'Terlambat' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge text-bg-{{ $recordBadge }}">{{ $record->status }}</span>
                                    </td>
                                    <td class="text-end pe-3"><a href="{{ route('immunizations.show', $record) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat imunisasi tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <div class="alert alert-info mt-4 mb-0" role="note">
        Data jadwal dan riwayat imunisasi yang ditampilkan merupakan data simulasi untuk keperluan demonstrasi dan pengujian sistem.
    </div>
@endsection
