@extends('layouts.app')

@section('title', 'Edit Aturan Imunisasi')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Edit Aturan Jadwal</h1>
        <p class="text-secondary mb-0">Perubahan konfigurasi tidak menghapus riwayat imunisasi yang sudah tercatat.</p>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('admin.immunization_schedules._form', [
                'formAction' => route('immunization-schedules.update', $schedule),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
