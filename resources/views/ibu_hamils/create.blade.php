@extends('layouts.app')
@section('title', 'Tambah Ibu Hamil')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1">Tambah Ibu Hamil</h1>
            <p class="text-secondary mb-0">Masukkan data identitas dan kehamilan ibu.</p>
        </div>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('ibu_hamils._form', [
                'formAction' => route('ibu-hamils.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan',
                'ibuHamil' => null,
            ])
        </div>
    </section>
@endsection
