@extends('layouts.app')

@section('title', 'Tambah Imunisasi Ibu Hamil')

@section('content')
    <div class="mb-4">
        <a href="{{ route('ibu-immunizations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
        <h1 class="h2 mt-3 mb-1">Tambah Imunisasi Ibu Hamil</h1>
        <p class="text-secondary mb-0">Catat pemberian atau jadwal imunisasi ibu hamil.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('ibu_immunizations._form', [
                'formAction' => route('ibu-immunizations.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Imunisasi',
                'ibuImmunization' => null,
            ])
        </div>
    </section>
@endsection
