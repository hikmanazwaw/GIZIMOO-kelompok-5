@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="row justify-content-center py-4 py-lg-5">
        <div class="col-12 col-md-8 col-lg-5">
            <section class="card page-card">
                <div class="card-body p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <span class="text-success fs-1"><i class="bi bi-shield-lock"></i></span>
                        <h1 class="h3 mt-2 mb-1">Masuk ke GIZIMOO</h1>
                        <p class="text-secondary mb-0">Gunakan akun yang diberikan administrator.</p>
                    </div>
                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Kata sandi</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="current-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-gizimoo w-100">Masuk</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
