@extends('layouts.app')

@section('title', 'Ubah Riwayat Imunisasi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('immunizations.show', $immunization) }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke detail
        </a>
        <h1 class="h2 mt-3 mb-1">Ubah Riwayat Imunisasi</h1>
        <p class="text-secondary mb-0">Perbarui informasi imunisasi balita.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('immunizations._form', [
                'formAction' => route('immunizations.update', $immunization),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
