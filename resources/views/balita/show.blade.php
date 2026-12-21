@extends('layouts.app')

@section('title', 'Detail Profil Balita')

@section('content')
    @php
        $profileLabel = $balita->nama_anak;
    @endphp
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('balita.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Profil Balita</h1>
            <p class="text-secondary mb-0">Informasi pemantauan {{ $profileLabel }}.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('immunization-timelines.child', $balita) }}" class="btn btn-outline-success">
                <i class="bi bi-calendar2-heart me-1"></i> Jadwal Imunisasi
            </a>
            <a href="{{ route('monitoring.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2 me-1"></i> Pemantauan Gizi
            </a>
            <a href="{{ route('monitoring.nutrition-charts', ['category' => 'balita', 'profile' => $balita->getKey(), 'range' => 'all']) }}" class="btn btn-gizimoo">
                <i class="bi bi-graph-up-arrow me-1"></i> Lihat Grafik
            </a>
            <a href="{{ route('consultations.online.midwives', ['balita_id' => $balita->getKey()]) }}" class="btn btn-outline-primary">
                <i class="bi bi-chat-dots me-1"></i> Konsultasi Online
            </a>
            @can('update', $balita)
                <a href="{{ route('balita.edit', $balita) }}" class="btn btn-gizimoo">
                    <i class="bi bi-pencil me-1"></i> Ubah Profil
                </a>
            @endcan
        </div>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @auth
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
            @else
                <p class="mb-0">Identitas pribadi disamarkan. Profil ini ditampilkan untuk pemantauan publik dengan persetujuan keluarga.</p>
            @endauth
        </div>
    </section>

    <section class="mt-4" aria-labelledby="latest-growth-title">
        <h2 class="h4 mb-3" id="latest-growth-title">Ringkasan Pemantauan Terbaru</h2>
        @if ($latestGrowthRecord)
            <div class="card page-card">
                <div class="card-body p-3 p-lg-4">
                    <p class="small text-secondary mb-3">Pemeriksaan {{ $latestGrowthRecord->tanggal_pemeriksaan->translatedFormat('d F Y') }}. Informasi berikut adalah hasil pencatatan, bukan diagnosis medis.</p>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Berat badan</div><div class="h5 mb-0">{{ number_format((float) $latestGrowthRecord->berat_badan, 2, ',', '.') }} kg</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Tinggi badan</div><div class="h5 mb-0">{{ number_format((float) $latestGrowthRecord->tinggi_badan, 2, ',', '.') }} cm</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Lingkar kepala</div><div class="h5 mb-0">{{ $latestGrowthRecord->lingkar_kepala ? number_format((float) $latestGrowthRecord->lingkar_kepala, 1, ',', '.').' cm' : 'Belum dicatat' }}</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Status yang dicatat</div><div class="h5 mb-0">{{ $latestGrowthRecord->status_gizi }}</div></div>
                    </div>
                    @if ($weightChange !== null && $heightChange !== null)
                        <p class="small text-secondary mt-3 mb-0">
                            Perubahan dari pemeriksaan sebelumnya:
                            berat {{ $weightChange >= 0 ? '+' : '' }}{{ number_format($weightChange, 2, ',', '.') }} kg,
                            tinggi badan {{ $heightChange >= 0 ? '+' : '' }}{{ number_format($heightChange, 2, ',', '.') }} cm.
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-light border mb-0">Belum ada hasil pengukuran untuk ditampilkan.</div>
        @endif
    </section>

    <section class="mt-4" aria-labelledby="growth-charts-title">
        <h2 class="h4 mb-3" id="growth-charts-title">Grafik Perkembangan</h2>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                @include('monitoring._line_chart', ['chartPoints' => $weightChart, 'chartTitle' => 'Berat badan', 'chartUnit' => 'kg'])
            </div>
            <div class="col-12 col-lg-6">
                @include('monitoring._line_chart', ['chartPoints' => $heightChart, 'chartTitle' => 'Tinggi badan', 'chartUnit' => 'cm'])
            </div>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center gap-3 mt-5 mb-3">
        <div>
            <h2 class="h4 mb-1">Riwayat Catatan Gizi</h2>
            <p class="text-secondary mb-0">Hasil pemeriksaan pertumbuhan {{ $profileLabel }}.</p>
        </div>
        @can('create', App\Models\GrowthRecord::class)
            <a href="{{ route('growth-records.create', ['balita_id' => $balita->id]) }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pemeriksaan
            </a>
        @endcan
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
                                            'Gizi Baik' => 'success',
                                            'Gizi Kurang' => 'warning',
                                            'Gizi Buruk' => 'danger',
                                            'Gizi Lebih' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $statusClass }}">{{ $growthRecord->status_gizi }}</span>
                                </td>
                                <td>@auth {{ $growthRecord->catatan ?: '-' }} @else — @endauth</td>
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
            <p class="text-secondary mb-0">Data vaksin yang diberikan atau dijadwalkan untuk {{ $profileLabel }}.</p>
        </div>
        @can('create', App\Models\Immunization::class)
            <a href="{{ route('immunizations.create', ['balita_id' => $balita->id]) }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Imunisasi
            </a>
        @endcan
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
