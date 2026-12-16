@extends('layouts.app')
@section('title', 'Detail Ibu Hamil')
@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">{{ $ibuHamil->nama_ibu }}</h1>
            <p class="text-secondary mb-0">Detail data ibu hamil.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ibu-hamils.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <a href="{{ route('ibu-hamils.edit', $ibuHamil) }}" class="btn btn-gizimoo"><i class="bi bi-pencil me-1"></i> Edit</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <section class="card page-card h-100">
                <div class="card-header bg-white fw-bold">Identitas Ibu</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">NIK</dt><dd class="col-sm-8">{{ $ibuHamil->nik_ibu }}</dd>
                        <dt class="col-sm-4">Nama Ibu</dt><dd class="col-sm-8">{{ $ibuHamil->nama_ibu }}</dd>
                        <dt class="col-sm-4">Tanggal Lahir</dt><dd class="col-sm-8">{{ $ibuHamil->tanggal_lahir->translatedFormat('d F Y') }}</dd>
                        <dt class="col-sm-4">Usia</dt><dd class="col-sm-8">{{ $ibuHamil->umur }}</dd>
                        <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $ibuHamil->alamat }}</dd>
                        <dt class="col-sm-4">Nomor HP</dt><dd class="col-sm-8">{{ $ibuHamil->no_hp }}</dd>
                        <dt class="col-sm-4">Nama Suami</dt><dd class="col-sm-8">{{ $ibuHamil->nama_suami ?: '-' }}</dd>
                    </dl>
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="card page-card h-100">
                <div class="card-header bg-white fw-bold">Informasi Kehamilan</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Urutan Kehamilan</dt><dd class="col-sm-7">{{ $ibuHamil->kehamilan_ke }}</dd>
                        <dt class="col-sm-5">HPHT</dt><dd class="col-sm-7">{{ $ibuHamil->hpht_indonesia }}</dd>
                        <dt class="col-sm-5">HPL</dt><dd class="col-sm-7">{{ $ibuHamil->hpl_indonesia }}</dd>
                        <dt class="col-sm-5">Usia Kehamilan</dt><dd class="col-sm-7">{{ $ibuHamil->usia_kehamilan }}</dd>
                        <dt class="col-sm-5">Golongan Darah</dt><dd class="col-sm-7">{{ $ibuHamil->golongan_darah ?: '-' }}</dd>
                        <dt class="col-sm-5">Berat Badan Awal</dt><dd class="col-sm-7">{{ $ibuHamil->berat_badan_awal ? number_format((float) $ibuHamil->berat_badan_awal, 2, ',', '.') .' kg' : '-' }}</dd>
                        <dt class="col-sm-5">Tinggi Badan</dt><dd class="col-sm-7">{{ $ibuHamil->tinggi_badan ? number_format((float) $ibuHamil->tinggi_badan, 2, ',', '.') .' cm' : '-' }}</dd>
                        <dt class="col-sm-5">Status</dt><dd class="col-sm-7">{{ $ibuHamil->status_kehamilan }}</dd>
                    </dl>
                </div>
            </section>
        </div>
        <div class="col-12">
            <section class="card page-card">
                <div class="card-header bg-white fw-bold">Catatan Tambahan</div>
                <div class="card-body">{{ $ibuHamil->catatan ?: '-' }}</div>
            </section>
        </div>
    </div>

    <form action="{{ route('ibu-hamils.destroy', $ibuHamil) }}" method="POST" class="mt-4" onsubmit="return confirm('Yakin ingin menghapus data ibu hamil ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Hapus</button>
    </form>
@endsection
