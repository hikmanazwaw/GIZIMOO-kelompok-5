@extends('layouts.app')

@section('title', 'Ubah Profil Balita')

@section('content')
    <div class="mb-4">
        <a href="{{ route('balita.show', $balita) }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke detail
        </a>
        <h1 class="h2 mt-3 mb-1">Ubah Profil Balita</h1>
        <p class="text-secondary mb-0">Perbarui data {{ $balita->nama_anak }}.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('balita._form', [
                'balita' => $balita,
                'formAction' => route('balita.update', $balita),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
