@extends('layouts.app')

@section('title', 'Ubah Catatan Gizi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('growth-records.show', $growthRecord) }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke detail
        </a>
        <h1 class="h2 mt-3 mb-1">Ubah Catatan Gizi</h1>
        <p class="text-secondary mb-0">Perbarui hasil pemeriksaan {{ $growthRecord->balita->nama_anak }}.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('growth_records._form', [
                'formAction' => route('growth-records.update', $growthRecord),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
