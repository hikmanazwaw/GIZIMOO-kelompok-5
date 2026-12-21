@extends('layouts.app')

@section('title', 'Konsultasi Offline')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <a href="{{ route('consultations.index') }}" class="text-decoration-none text-success">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Pilihan Layanan Konsultasi
            </a>
            <p class="text-uppercase small fw-bold text-success mt-3 mb-2">Layanan Tatap Muka</p>
            <h1 class="h2 mb-1">Konsultasi Offline</h1>
            <p class="text-secondary mb-0">Ajukan jadwal pertemuan langsung atau telepon terjadwal dengan bidan.</p>
        </div>
        <a href="{{ route('consultations.create', ['method' => 'tatap_muka']) }}" class="btn btn-gizimoo">
            <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i> Ajukan Jadwal
        </a>
    </div>

    <section class="row g-4" aria-label="Informasi bidan">
        @forelse ($bidans as $bidan)
            <div class="col-12 col-md-6">
                <article class="card page-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex gap-3 align-items-start">
                            <img src="{{ $bidan->avatar_url }}" alt="Avatar {{ $bidan->nama_bidan }}" class="rounded-circle object-fit-cover border" width="72" height="72">
                            <div>
                                <h2 class="h5 mb-1">{{ $bidan->nama_bidan }}</h2>
                                <p class="text-secondary small mb-2"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $bidan->tempat_praktik ?: 'Lokasi praktik belum dicantumkan' }}</p>
                                <p class="small mb-2"><i class="bi bi-clock me-1" aria-hidden="true"></i>{{ $bidan->jadwal_praktik ?: 'Jadwal praktik belum dicantumkan' }}</p>
                                <span class="badge {{ $bidan->status_badge_class }}">{{ $bidan->status_aktif }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border">Belum ada bidan aktif.</div></div>
        @endforelse
    </section>

    <section class="mt-5" aria-labelledby="offline-history-heading">
        <h2 class="h4 mb-3" id="offline-history-heading">Status dan Riwayat Jadwal</h2>
        <div class="card page-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Bidan</th><th>Tanggal Pengajuan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->bidan->nama_bidan }}</td>
                                <td>{{ $consultation->created_at->format('d/m/Y H:i') }}</td>
                                <td><span class="badge {{ $consultation->status_badge_class }}">{{ $consultation->status_label }}</span></td>
                                <td class="text-end"><a href="{{ route('consultations.show', $consultation) }}" class="btn btn-sm btn-outline-success">Buka</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada pengajuan jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
