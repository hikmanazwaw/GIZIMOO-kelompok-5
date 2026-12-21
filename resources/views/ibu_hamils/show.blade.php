@extends('layouts.app')
@section('title', 'Detail Ibu Hamil')
@section('content')
    @php
        $profileLabel = $ibuHamil->nama_ibu;
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">{{ $profileLabel }}</h1>
            <p class="text-secondary mb-0">Detail data ibu hamil.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ibu-hamils.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <a href="{{ route('monitoring.index') }}" class="btn btn-outline-secondary">Pemantauan Gizi</a>
            <a href="{{ route('monitoring.nutrition-charts', ['category' => 'ibu', 'profile' => $ibuHamil->getKey(), 'range' => 'all']) }}" class="btn btn-gizimoo">
                <i class="bi bi-graph-up-arrow me-1"></i> Lihat Grafik
            </a>
            <a href="{{ route('immunization-timelines.mother', $ibuHamil) }}" class="btn btn-outline-success">
                <i class="bi bi-calendar2-heart me-1"></i> Jadwal Imunisasi
            </a>
            <a href="{{ route('consultations.online.midwives', ['ibu_hamil_id' => $ibuHamil->getKey()]) }}" class="btn btn-outline-primary">
                <i class="bi bi-chat-dots me-1"></i> Konsultasi Online
            </a>
            @can('update', $ibuHamil)
                <a href="{{ route('ibu-hamils.edit', $ibuHamil) }}" class="btn btn-gizimoo"><i class="bi bi-pencil me-1"></i> Edit</a>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <section class="card page-card h-100">
                <div class="card-header bg-white fw-bold">Identitas Ibu</div>
                <div class="card-body">
                    @auth
                    <dl class="row mb-0">
                        <dt class="col-sm-4">NIK</dt><dd class="col-sm-8">{{ $ibuHamil->nik_ibu }}</dd>
                        <dt class="col-sm-4">Nama Ibu</dt><dd class="col-sm-8">{{ $ibuHamil->nama_ibu }}</dd>
                        <dt class="col-sm-4">Tanggal Lahir</dt><dd class="col-sm-8">{{ $ibuHamil->tanggal_lahir->translatedFormat('d F Y') }}</dd>
                        <dt class="col-sm-4">Usia</dt><dd class="col-sm-8">{{ $ibuHamil->umur }}</dd>
                        <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $ibuHamil->alamat }}</dd>
                        <dt class="col-sm-4">Nomor HP</dt><dd class="col-sm-8">{{ $ibuHamil->no_hp }}</dd>
                        <dt class="col-sm-4">Nama Suami</dt><dd class="col-sm-8">{{ $ibuHamil->nama_suami ?: '-' }}</dd>
                    </dl>
                    @else
                        <p class="mb-0">Identitas pribadi disamarkan. Profil ini ditampilkan untuk pemantauan publik dengan persetujuan ibu.</p>
                    @endauth
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="card page-card h-100">
                <div class="card-header bg-white fw-bold">Informasi Kehamilan</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        @auth
                        <dt class="col-sm-5">Urutan Kehamilan</dt><dd class="col-sm-7">{{ $ibuHamil->kehamilan_ke }}</dd>
                        <dt class="col-sm-5">HPHT</dt><dd class="col-sm-7">{{ $ibuHamil->hpht_indonesia }}</dd>
                        <dt class="col-sm-5">HPL</dt><dd class="col-sm-7">{{ $ibuHamil->hpl_indonesia }}</dd>
                        @endauth
                        <dt class="col-sm-5">Usia Kehamilan</dt><dd class="col-sm-7">{{ $ibuHamil->usia_kehamilan }}</dd>
                        @auth
                        <dt class="col-sm-5">Golongan Darah</dt><dd class="col-sm-7">{{ $ibuHamil->golongan_darah ?: '-' }}</dd>
                        <dt class="col-sm-5">Berat Badan Awal</dt><dd class="col-sm-7">{{ $ibuHamil->berat_badan_awal ? number_format((float) $ibuHamil->berat_badan_awal, 2, ',', '.') .' kg' : '-' }}</dd>
                        <dt class="col-sm-5">Tinggi Badan</dt><dd class="col-sm-7">{{ $ibuHamil->tinggi_badan ? number_format((float) $ibuHamil->tinggi_badan, 2, ',', '.') .' cm' : '-' }}</dd>
                        @endauth
                        <dt class="col-sm-5">Status</dt><dd class="col-sm-7">{{ $ibuHamil->status_kehamilan }}</dd>
                    </dl>
                </div>
            </section>
        </div>
        <div class="col-12">
            @auth
            <section class="card page-card">
                <div class="card-header bg-white fw-bold">Catatan Tambahan</div>
                <div class="card-body">{{ $ibuHamil->catatan ?: '-' }}</div>
            </section>
            @endauth
        </div>
    </div>

    <section class="mt-4" aria-labelledby="latest-pregnancy-check-title">
        <h2 class="h4 mb-3" id="latest-pregnancy-check-title">Ringkasan Pemeriksaan Terbaru</h2>
        @if ($latestGrowthRecord)
            <div class="card page-card">
                <div class="card-body p-3 p-lg-4">
                    <p class="small text-secondary mb-3">Pemeriksaan {{ $latestGrowthRecord->tanggal_pemeriksaan->translatedFormat('d F Y') }}. Hasil ditampilkan sebagai catatan dan tidak menjadi diagnosis otomatis.</p>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Usia kehamilan saat pemeriksaan</div><div class="h5 mb-0">{{ $latestGrowthRecord->usia_kehamilan ?: 'Belum dicatat' }}</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Berat badan</div><div class="h5 mb-0">{{ number_format((float) $latestGrowthRecord->berat_badan, 2, ',', '.') }} kg</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">LiLA</div><div class="h5 mb-0">{{ number_format((float) $latestGrowthRecord->lingkar_lengan_atas, 1, ',', '.') }} cm</div></div>
                        <div class="col-6 col-lg-3"><div class="small text-secondary">Tekanan darah</div><div class="h5 mb-0">{{ $latestGrowthRecord->tekanan_darah ?: 'Belum dicatat' }}</div></div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-light border mb-0">Belum ada hasil pemeriksaan untuk ditampilkan.</div>
        @endif
    </section>

    <section class="mt-4" aria-labelledby="mother-growth-charts-title">
        <h2 class="h4 mb-3" id="mother-growth-charts-title">Grafik Pemantauan</h2>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                @include('monitoring._line_chart', ['chartPoints' => $weightChart, 'chartTitle' => 'Berat badan ibu', 'chartUnit' => 'kg'])
            </div>
            <div class="col-12 col-lg-6">
                @include('monitoring._line_chart', ['chartPoints' => $heightChart, 'chartTitle' => 'Tinggi badan ibu', 'chartUnit' => 'cm'])
            </div>
        </div>
    </section>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-5 mb-3">
        <div>
            <h2 class="h4 mb-1">Riwayat Pemantauan Gizi</h2>
            <p class="text-secondary mb-0">Catatan pemeriksaan {{ $profileLabel }}.</p>
        </div>
        @can('create', App\Models\IbuGrowthRecord::class)
            <a href="{{ route('ibu-growth-records.create', ['ibu_hamil_id' => $ibuHamil->id]) }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Catatan
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Usia Kehamilan</th>
                            <th>Berat Badan</th>
                            <th>LiLA</th>
                            <th>Tekanan Darah</th>
                            <th>TTD</th>
                            <th>Status Gizi</th>
                            <th>Catatan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ibuHamil->ibuGrowthRecords as $record)
                            <tr>
                                <td class="text-nowrap">{{ $record->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $record->usia_kehamilan ?: '-' }}</td>
                                <td>{{ number_format((float) $record->berat_badan, 2, ',', '.') }} kg</td>
                                <td>{{ number_format((float) $record->lingkar_lengan_atas, 1, ',', '.') }} cm</td>
                                <td>{{ $record->tekanan_darah ?: 'Data belum tersedia' }}</td>
                                <td>{{ $record->pemberian_ttd_text }}</td>
                                <td>
                                    @if ($record->status_gizi === 'Normal')
                                        <span class="badge text-bg-success">{{ $record->status_gizi }}</span>
                                    @elseif ($record->status_gizi === 'Risiko KEK')
                                        <span class="badge text-bg-warning">{{ $record->status_gizi }}</span>
                                    @else
                                        <span class="badge text-bg-danger">{{ $record->status_gizi }}</span>
                                    @endif
                                </td>
                                <td>@auth {{ $record->catatan ?: '-' }} @else — @endauth</td>
                                <td class="text-end">
                                    <a href="{{ route('ibu-growth-records.show', $record) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada catatan pemantauan gizi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-5 mb-3">
        <div>
            <h2 class="h4 mb-1">Riwayat Imunisasi Ibu</h2>
            <p class="text-secondary mb-0">Riwayat pemberian dan jadwal imunisasi {{ $profileLabel }}.</p>
        </div>
        @can('create', App\Models\IbuImmunization::class)
            <a href="{{ route('ibu-immunizations.create', ['ibu_hamil_id' => $ibuHamil->id]) }}" class="btn btn-gizimoo">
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
                            <th>Imunisasi</th>
                            <th>Jenis</th>
                            <th>Tanggal Pemberian</th>
                            <th>Usia Kehamilan</th>
                            <th>Jadwal Berikutnya</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ibuHamil->immunizations as $immunization)
                            <tr>
                                <td>{{ $immunization->nama_imunisasi }}</td>
                                <td>{{ $immunization->jenis_imunisasi }}</td>
                                <td class="text-nowrap">{{ $immunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $immunization->usia_kehamilan_saat_imunisasi ?: '-' }}</td>
                                <td class="text-nowrap">{{ $immunization->tanggal_imunisasi_berikutnya?->format('d-m-Y') ?? '-' }}</td>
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
                                    <a href="{{ route('ibu-immunizations.show', $immunization) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada riwayat imunisasi ibu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    @can('delete', $ibuHamil)
        <form action="{{ route('ibu-hamils.destroy', $ibuHamil) }}" method="POST" class="mt-4" onsubmit="return confirm('Yakin ingin menghapus data ibu hamil ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
        </form>
    @endcan
@endsection
