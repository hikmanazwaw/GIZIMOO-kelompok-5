@extends('layouts.app')

@section('title', 'Ubah Akun Pengguna')

@section('content')
    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="text-decoration-none text-gizimoo"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <h1 class="h2 mt-3">Ubah Akun Pengguna</h1>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @include('admin.users._form', [
                'formAction' => route('users.update', $user),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </section>
@endsection
