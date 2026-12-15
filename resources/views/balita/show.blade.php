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
@endsection
