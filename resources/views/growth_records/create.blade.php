@extends('layouts.app')

@section('title', 'Tambah Catatan Gizi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('growth-records.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
        <h1 class="h2 mt-3 mb-1">Tambah Catatan Gizi</h1>
        <p class="text-secondary mb-0">Masukkan hasil pemeriksaan pertumbuhan balita.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('growth_records._form', [
                'formAction' => route('growth-records.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Catatan',
            ])
        </div>
    </section>
@endsection
