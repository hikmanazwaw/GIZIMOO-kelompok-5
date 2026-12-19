@extends('layouts.app')

@section('title', 'Tambah Aturan Imunisasi')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Tambah Aturan Jadwal</h1>
        <p class="text-secondary mb-0">Catat rentang usia, cakupan, versi, dan sumber resmi sebelum aturan diaktifkan.</p>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('admin.immunization_schedules._form', [
                'formAction' => route('immunization-schedules.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Aturan',
            ])
        </div>
    </section>
@endsection
