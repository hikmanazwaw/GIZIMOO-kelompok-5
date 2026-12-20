@extends('layouts.app')

@section('title', 'Detail Imunisasi Ibu Hamil')

@section('content')
    @php
        $profileLabel = auth()->guest() ? 'ibu terpublikasi' : $ibuImmunization->ibuHamil->nama_ibu;
    @endphp
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('ibu-immunizations.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Imunisasi Ibu Hamil</h1>
            <p class="text-secondary mb-0">Informasi vaksin untuk {{ $profileLabel }}.</p>
        </div>
        @can('update', $ibuImmunization)
            <a href="{{ route('ibu-immunizations.edit', $ibuImmunization) }}" class="btn btn-gizimoo">
                <i class="bi bi-pencil me-1"></i> Ubah Imunisasi
            </a>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="card page-card h-100">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Identitas Ibu</h2>
                    @auth
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Nama Ibu</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->ibuHamil->nama_ibu }}</dd>
                        <dt class="col-sm-5 py-2">NIK</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->ibuHamil->nik_ibu }}</dd>
                        <dt class="col-sm-5 py-2">Tanggal Lahir</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->ibuHamil->tanggal_lahir->format('d-m-Y') }}</dd>
                        <dt class="col-sm-5 py-2">HPHT</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->ibuHamil->hpht->format('d-m-Y') }}</dd>
                        <dt class="col-sm-5 py-2">HPL</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->ibuHamil->hpl->format('d-m-Y') }}</dd>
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
                    <h2 class="h5 mb-3">Informasi Imunisasi</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Nama Imunisasi</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->nama_imunisasi }}</dd>
                        <dt class="col-sm-5 py-2">Jenis Imunisasi</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->jenis_imunisasi }}</dd>
                        <dt class="col-sm-5 py-2">Tanggal Pemberian</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</dd>
                        <dt class="col-sm-5 py-2">Usia Kehamilan</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->usia_kehamilan_saat_imunisasi ?? '-' }}</dd>
                        @auth
                            <dt class="col-sm-5 py-2">Lokasi Pemberian</dt>
                            <dd class="col-sm-7 py-2">{{ $ibuImmunization->lokasi_pemberian ?? '-' }}</dd>
                        @endauth
                        <dt class="col-sm-5 py-2">Jadwal Berikutnya</dt>
                        <dd class="col-sm-7 py-2">{{ $ibuImmunization->tanggal_imunisasi_berikutnya?->format('d-m-Y') ?? '-' }}</dd>
                        <dt class="col-sm-5 py-2">Status</dt>
                        <dd class="col-sm-7 py-2">
                            @if ($ibuImmunization->status === 'Sudah Diberikan')
                                <span class="badge text-bg-success">{{ $ibuImmunization->status }}</span>
                            @elseif ($ibuImmunization->status === 'Terjadwal')
                                <span class="badge text-bg-primary">{{ $ibuImmunization->status }}</span>
                            @else
                                <span class="badge text-bg-danger">{{ $ibuImmunization->status }}</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </section>
        </div>
    </div>

    @auth
    <section class="card page-card mt-4">
        <div class="card-body p-3 p-lg-4">
            <h2 class="h5 mb-3">Catatan Tambahan</h2>
            <p class="mb-0">{{ $ibuImmunization->catatan ?? '-' }}</p>
        </div>
    </section>
    @endauth

    @can('update', $ibuImmunization)
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('ibu-immunizations.edit', $ibuImmunization) }}" class="btn btn-gizimoo">Ubah</a>
            @can('delete', $ibuImmunization)
                <form action="{{ route('ibu-immunizations.destroy', $ibuImmunization) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat imunisasi ibu hamil ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                </form>
            @endcan
        </div>
    @endcan
@endsection
