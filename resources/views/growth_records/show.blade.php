@extends('layouts.app')

@section('title', 'Detail Catatan Gizi')

@section('content')
    @php
        $profileLabel = auth()->guest() ? 'balita terpublikasi' : $growthRecord->balita->nama_anak;
    @endphp
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('growth-records.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Catatan Gizi</h1>
            <p class="text-secondary mb-0">Pemeriksaan {{ $profileLabel }}.</p>
        </div>
        @can('update', $growthRecord)
            <a href="{{ route('growth-records.edit', $growthRecord) }}" class="btn btn-gizimoo">
                <i class="bi bi-pencil me-1"></i> Ubah Catatan
            </a>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="card page-card h-100">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Identitas Balita</h2>
                    @auth
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Nama Anak</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->balita->nama_anak }}</dd>

                        <dt class="col-sm-5 py-2">NIK Anak</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->balita->nik_anak }}</dd>

                        <dt class="col-sm-5 py-2">Jenis Kelamin</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->balita->jenis_kelamin }}</dd>

                        <dt class="col-sm-5 py-2">Tanggal Lahir</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->balita->tanggal_lahir->format('d-m-Y') }}</dd>

                        <dt class="col-sm-5 py-2">Usia Saat Pemeriksaan</dt>
                        <dd class="col-sm-7 py-2">
                            @if ($growthRecord->usia_saat_pemeriksaan_bulan !== null)
                                {{ $growthRecord->usia_saat_pemeriksaan_bulan }} bulan
                            @else
                                —
                            @endif
                        </dd>
                    </dl>
                    @else
                        <p class="mb-0">Identitas pribadi disamarkan.</p>
                    @endauth
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="card page-card h-100">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Hasil Pemeriksaan</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Tanggal Pemeriksaan</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</dd>

                        <dt class="col-sm-5 py-2">Berat Badan</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->berat_badan }} kg</dd>

                        <dt class="col-sm-5 py-2">Tinggi Badan</dt>
                        <dd class="col-sm-7 py-2">{{ $growthRecord->tinggi_badan }} cm</dd>

                        <dt class="col-sm-5 py-2">Lingkar Kepala</dt>
                        <dd class="col-sm-7 py-2">
                            {{ $growthRecord->lingkar_kepala !== null ? $growthRecord->lingkar_kepala.' cm' : 'Tidak diukur' }}
                        </dd>

                        <dt class="col-sm-5 py-2">Status Gizi</dt>
                        <dd class="col-sm-7 py-2">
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
                        </dd>

                        @auth
                            <dt class="col-sm-5 py-2">Catatan</dt>
                            <dd class="col-sm-7 py-2">{{ $growthRecord->catatan ?: 'Tidak ada catatan.' }}</dd>
                        @endauth
                    </dl>
                </div>
            </section>
        </div>
    </div>
@endsection
