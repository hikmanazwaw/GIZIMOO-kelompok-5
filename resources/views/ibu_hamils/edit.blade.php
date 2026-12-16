@extends('layouts.app')
@section('title', 'Ubah Ibu Hamil')
@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Ubah Ibu Hamil</h1>
        <p class="text-secondary mb-0">Perbarui data identitas dan kehamilan ibu.</p>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('ibu_hamils._form', [
                'formAction' => route('ibu-hamils.update', $ibuHamil),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
                'ibuHamil' => $ibuHamil,
            ])
        </div>
    </section>
@endsection
