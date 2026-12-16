@extends('layouts.app')

@section('title', 'Ubah Imunisasi Ibu Hamil')

@section('content')
    <div class="mb-4">
        <a href="{{ route('ibu-immunizations.show', $ibuImmunization) }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke detail
        </a>
        <h1 class="h2 mt-3 mb-1">Ubah Imunisasi Ibu Hamil</h1>
        <p class="text-secondary mb-0">Perbarui riwayat atau jadwal imunisasi.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('ibu_immunizations._form', [
                'formAction' => route('ibu-immunizations.update', $ibuImmunization),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
