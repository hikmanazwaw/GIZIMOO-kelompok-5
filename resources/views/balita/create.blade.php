@extends('layouts.app')

@section('title', 'Tambah Profil Balita')

@section('content')
    <div class="mb-4">
        <a href="{{ route('balita.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
        <h1 class="h2 mt-3 mb-1">Tambah Profil Balita</h1>
        <p class="text-secondary mb-0">Lengkapi data balita dengan benar.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('balita._form', [
                'balita' => null,
                'formAction' => route('balita.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Profil',
            ])
        </div>
    </section>
@endsection
