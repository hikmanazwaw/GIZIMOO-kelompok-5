@extends('layouts.app')

@section('title', 'Tambah Riwayat Imunisasi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('immunizations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
        <h1 class="h2 mt-3 mb-1">Tambah Riwayat Imunisasi</h1>
        <p class="text-secondary mb-0">Catat pemberian atau jadwal imunisasi balita.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('immunizations._form', [
                'formAction' => route('immunizations.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Riwayat',
                'immunization' => null,
            ])
        </div>
    </section>
@endsection
