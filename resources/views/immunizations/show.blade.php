@extends('layouts.app')

@section('title', 'Detail Riwayat Imunisasi')

@section('content')
    @php
        $profileLabel = auth()->guest() ? 'balita terpublikasi' : $immunization->balita->nama_anak;
    @endphp
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('immunizations.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Riwayat Imunisasi</h1>
            <p class="text-secondary mb-0">Informasi vaksin untuk {{ $profileLabel }}.</p>
        </div>
        @can('update', $immunization)
            <a href="{{ route('immunizations.edit', $immunization) }}" class="btn btn-gizimoo">
                <i class="bi bi-pencil me-1"></i> Ubah Imunisasi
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
                        <dd class="col-sm-7 py-2">{{ $immunization->balita->nama_anak }}</dd>
                        <dt class="col-sm-5 py-2">NIK Anak</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->balita->nik_anak }}</dd>
                        <dt class="col-sm-5 py-2">Jenis Kelamin</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->balita->jenis_kelamin }}</dd>
                        <dt class="col-sm-5 py-2">Tanggal Lahir</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->balita->tanggal_lahir->format('d-m-Y') }}</dd>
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
                    <h2 class="h5 mb-3">Detail Imunisasi</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Nama Imunisasi</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->nama_imunisasi }}</dd>
                        <dt class="col-sm-5 py-2">Jenis Imunisasi</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->jenis_imunisasi }}</dd>
                        <dt class="col-sm-5 py-2">Tanggal Pemberian</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</dd>
                        <dt class="col-sm-5 py-2">Usia Saat Pemberian</dt>
                        <dd class="col-sm-7 py-2">
                            {{ $immunization->usia_saat_imunisasi_bulan !== null ? $immunization->usia_saat_imunisasi_bulan.' bulan' : ($immunization->usia_pemberian ?? '-') }}
                        </dd>
                        @auth
                            <dt class="col-sm-5 py-2">Lokasi Pemberian</dt>
                            <dd class="col-sm-7 py-2">{{ $immunization->lokasi_pemberian ?? '-' }}</dd>
                        @endauth
                        <dt class="col-sm-5 py-2">Jadwal Berikutnya</dt>
                        <dd class="col-sm-7 py-2">{{ $immunization->jadwal_berikutnya_indonesia ?? '-' }}</dd>
                        <dt class="col-sm-5 py-2">Status</dt>
                        <dd class="col-sm-7 py-2">
                            @if ($immunization->status === 'Sudah Diberikan')
                                <span class="badge text-bg-success">{{ $immunization->status }}</span>
                            @elseif ($immunization->status === 'Terjadwal')
                                <span class="badge text-bg-primary">{{ $immunization->status }}</span>
                            @else
                                <span class="badge text-bg-danger">{{ $immunization->status }}</span>
                            @endif
                        </dd>
                        @auth
                            <dt class="col-sm-5 py-2">Catatan</dt>
                            <dd class="col-sm-7 py-2">{{ $immunization->catatan ?? '-' }}</dd>
                        @endauth
                    </dl>
                </div>
            </section>
        </div>
    </div>

    @can('update', $immunization)
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('immunizations.edit', $immunization) }}" class="btn btn-gizimoo">Ubah</a>
            @can('delete', $immunization)
                <form action="{{ route('immunizations.destroy', $immunization) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat imunisasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                </form>
            @endcan
        </div>
    @endcan
@endsection
