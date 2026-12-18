@extends('layouts.app')

@section('title', 'Detail Profil Balita')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('balita.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Profil Balita</h1>
            <p class="text-secondary mb-0">Informasi lengkap {{ $balita->nama_anak }}.</p>
        </div>
        <a href="{{ route('balita.edit', $balita) }}" class="btn btn-gizimoo">
            <i class="bi bi-pencil me-1"></i> Ubah Profil
        </a>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <dl class="row mb-0">
                <dt class="col-sm-4 col-lg-3 py-2">NIK Anak</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->nik_anak }}</dd>

                <dt class="col-sm-4 col-lg-3 py-2">Nama Anak</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->nama_anak }}</dd>

                <dt class="col-sm-4 col-lg-3 py-2">Jenis Kelamin</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->jenis_kelamin }}</dd>

                <dt class="col-sm-4 col-lg-3 py-2">Tanggal Lahir</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->tanggal_lahir->format('d-m-Y') }}</dd>

                <dt class="col-sm-4 col-lg-3 py-2">Usia</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->umur }}</dd>

                <dt class="col-sm-4 col-lg-3 py-2">Nama Ibu</dt>
                <dd class="col-sm-8 col-lg-9 py-2">{{ $balita->nama_ibu }}</dd>
            </dl>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center gap-3 mt-5 mb-3">
        <div>
            <h2 class="h4 mb-1">Riwayat Catatan Gizi</h2>
            <p class="text-secondary mb-0">Hasil pemeriksaan pertumbuhan {{ $balita->nama_anak }}.</p>
        </div>
        <a href="{{ route('growth-records.create', ['balita_id' => $balita->id]) }}" class="btn btn-gizimoo">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pemeriksaan
        </a>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal Pemeriksaan</th>
                            <th scope="col">Usia</th>
                            <th scope="col">Berat Badan</th>
                            <th scope="col">Tinggi Badan</th>
                            <th scope="col">Status Gizi</th>
                            <th scope="col">Catatan</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balita->growthRecords as $growthRecord)
                            <tr>
                                <td>{{ $growthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $growthRecord->usia_saat_pemeriksaan_bulan }} bulan</td>
                                <td>{{ $growthRecord->berat_badan }} kg</td>
                                <td>{{ $growthRecord->tinggi_badan }} cm</td>
                                <td>
                                    @php
                                        $statusClass = match ($growthRecord->status_gizi) {
                                            'Gizi baik' => 'success',
                                            'Gizi kurang' => 'warning',
                                            'Gizi buruk' => 'danger',
                                            'Gizi lebih' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $statusClass }}">{{ $growthRecord->status_gizi }}</span>
                                </td>
                                <td>{{ $growthRecord->catatan ?: '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('growth-records.show', $growthRecord) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">Belum ada catatan gizi untuk balita ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center gap-3 mt-5 mb-3">
        <div>
            <h2 class="h4 mb-1">Riwayat Imunisasi</h2>
            <p class="text-secondary mb-0">Data vaksin yang diberikan atau dijadwalkan untuk {{ $balita->nama_anak }}.</p>
        </div>
        <a href="{{ route('immunizations.create', ['balita_id' => $balita->id]) }}" class="btn btn-gizimoo">
            <i class="bi bi-plus-lg me-1"></i> Tambah Imunisasi
        </a>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama Imunisasi</th>
                            <th scope="col">Tanggal Pemberian</th>
                            <th scope="col">Jadwal Berikutnya</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balita->immunizations as $immunization)
                            <tr>
                                <td>{{ $immunization->nama_imunisasi }}</td>
                                <td>{{ $immunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $immunization->tanggal_imunisasi_berikutnya?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($immunization->status === 'Sudah Diberikan')
                                        <span class="badge text-bg-success">{{ $immunization->status }}</span>
                                    @elseif ($immunization->status === 'Terjadwal')
                                        <span class="badge text-bg-primary">{{ $immunization->status }}</span>
                                    @else
                                        <span class="badge text-bg-danger">{{ $immunization->status }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('immunizations.show', $immunization) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat imunisasi untuk balita ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
