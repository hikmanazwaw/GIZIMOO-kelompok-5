@extends('layouts.app')

@section('title', 'Detail Catatan Gizi Ibu Hamil')

@section('content')
    @php
        $profileLabel = auth()->guest() ? 'ibu terpublikasi' : $ibuGrowthRecord->ibuHamil->nama_ibu;
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('ibu-growth-records.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Catatan Gizi Ibu Hamil</h1>
            <p class="text-secondary mb-0">{{ $profileLabel }} — {{ $ibuGrowthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</p>
        </div>
        @can('update', $ibuGrowthRecord)
            <div class="d-flex gap-2">
                <a href="{{ route('ibu-growth-records.edit', $ibuGrowthRecord) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                @can('delete', $ibuGrowthRecord)
                    <form action="{{ route('ibu-growth-records.destroy', $ibuGrowthRecord) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan gizi ibu hamil ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
                    </form>
                @endcan
            </div>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="card page-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Identitas Ibu</h2>
                    @auth
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nama</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->ibuHamil->nama_ibu }}</dd>
                        <dt class="col-sm-5">NIK</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->ibuHamil->nik_ibu }}</dd>
                        <dt class="col-sm-5">Tanggal Lahir</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->ibuHamil->tanggal_lahir->format('d-m-Y') }}</dd>
                        <dt class="col-sm-5">HPHT</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->ibuHamil->hpht->format('d-m-Y') }}</dd>
                        <dt class="col-sm-5">HPL</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->ibuHamil->hpl->format('d-m-Y') }}</dd>
                    </dl>
                    @else
                        <p class="mb-0">Identitas pribadi disamarkan.</p>
                    @endauth
                </div>
            </section>
        </div>
        <div class="col-lg-7">
            <section class="card page-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Hasil Pemeriksaan &amp; Gizi</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Tanggal Pemeriksaan</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</dd>
                        <dt class="col-sm-5">Usia Kehamilan</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->usia_kehamilan ?? '-' }}</dd>
                        <dt class="col-sm-5">Berat Badan</dt><dd class="col-sm-7">{{ number_format((float) $ibuGrowthRecord->berat_badan, 2, ',', '.') }} kg</dd>
                        <dt class="col-sm-5">Tinggi Badan</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->tinggi_badan ? number_format((float) $ibuGrowthRecord->tinggi_badan, 2, ',', '.').' cm' : '-' }}</dd>
                        <dt class="col-sm-5">Lingkar Lengan Atas</dt><dd class="col-sm-7">{{ number_format((float) $ibuGrowthRecord->lingkar_lengan_atas, 1, ',', '.') }} cm</dd>
                        <dt class="col-sm-5">Tekanan Darah</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->tekanan_darah ?? '-' }}</dd>
                        <dt class="col-sm-5">Kadar Hb</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->kadar_hb !== null ? number_format((float) $ibuGrowthRecord->kadar_hb, 1, ',', '.').' g/dL' : '-' }}</dd>
                        <dt class="col-sm-5">Pemberian TTD</dt><dd class="col-sm-7">{{ $ibuGrowthRecord->pemberian_ttd_text }}</dd>
                        <dt class="col-sm-5">Status Gizi</dt>
                        <dd class="col-sm-7">
                            @if ($ibuGrowthRecord->status_gizi === 'Normal')
                                <span class="badge bg-success">{{ $ibuGrowthRecord->status_gizi }}</span>
                            @elseif ($ibuGrowthRecord->status_gizi === 'Risiko KEK')
                                <span class="badge bg-warning text-dark">{{ $ibuGrowthRecord->status_gizi }}</span>
                            @else
                                <span class="badge bg-danger">{{ $ibuGrowthRecord->status_gizi }}</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </section>
        </div>
        @auth
            <div class="col-12">
            <section class="card page-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Catatan Tambahan</h2>
                    <p class="mb-0">{{ $ibuGrowthRecord->catatan ?: '-' }}</p>
                </div>
            </section>
            </div>
        @endauth
    </div>
@endsection
