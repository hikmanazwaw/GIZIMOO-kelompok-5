@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-decoration-none text-gizimoo"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <h1 class="h2 mt-3">Tambah Akun Pengguna</h1>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('admin.users._form', [
                'formAction' => route('users.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Buat Akun',
            ])
        </div>
    </section>
@endsection
