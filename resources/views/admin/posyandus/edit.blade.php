@extends('layouts.app')

@section('title', 'Ubah Posyandu')

@section('content')
    <div class="mb-4">
        <a href="{{ route('posyandus.index') }}" class="text-decoration-none text-gizimoo"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <h1 class="h2 mt-3">Ubah Posyandu</h1>
    </div>
    <section class="card page-card"><div class="card-body p-3 p-lg-4">
        @include('admin.posyandus._form', ['formAction' => route('posyandus.update', $posyandu), 'formMethod' => 'PUT', 'submitLabel' => 'Simpan Perubahan'])
    </div></section>
@endsection
