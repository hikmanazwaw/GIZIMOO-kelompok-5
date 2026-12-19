@extends('layouts.app')

@section('title', 'Kategori Konsultasi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('consultations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke konsultasi
        </a>
        <h1 class="h2 mt-3 mb-1">Kategori Konsultasi</h1>
        <p class="text-secondary mb-0">Kategori yang dinonaktifkan tetap tersimpan pada riwayat konsultasi sebelumnya.</p>
    </div>

    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <h2 class="h5 mb-3">Tambah kategori</h2>
            <form action="{{ route('consultation-categories.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-12 col-md-4">
                    <label for="name" class="form-label">Nama</label>
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="120" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 col-md-5">
                    <label for="description" class="form-label">Deskripsi</label>
                    <input id="description" name="description" value="{{ old('description') }}" maxlength="2000" class="form-control">
                </div>
                <div class="col-6 col-md-1">
                    <label for="sort_order" class="form-label">Urutan</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="1000" value="{{ old('sort_order', 10) }}" class="form-control" required>
                </div>
                <input type="hidden" name="is_active" value="1">
                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-gizimoo w-100">Tambah</button>
                </div>
            </form>
        </div>
    </section>

    <div class="d-flex flex-column gap-3">
        @foreach ($categories as $category)
            <section class="card page-card">
                <div class="card-body p-3 p-lg-4">
                    <form action="{{ route('consultation-categories.update', $category) }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        @method('PUT')
                        <div class="col-12 col-md-4">
                            <label for="name-{{ $category->id }}" class="form-label">Nama</label>
                            <input id="name-{{ $category->id }}" name="name" value="{{ $category->name }}" maxlength="120" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-5">
                            <label for="description-{{ $category->id }}" class="form-label">Deskripsi</label>
                            <input id="description-{{ $category->id }}" name="description" value="{{ $category->description }}" maxlength="2000" class="form-control">
                        </div>
                        <div class="col-6 col-md-1">
                            <label for="sort-{{ $category->id }}" class="form-label">Urutan</label>
                            <input id="sort-{{ $category->id }}" name="sort_order" type="number" min="0" max="1000" value="{{ $category->sort_order }}" class="form-control" required>
                        </div>
                        <div class="col-6 col-md-2">
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check mb-2">
                                <input id="active-{{ $category->id }}" name="is_active" type="checkbox" value="1" class="form-check-input" @checked($category->is_active)>
                                <label for="active-{{ $category->id }}" class="form-check-label">Aktif</label>
                            </div>
                            <button type="submit" class="btn btn-outline-success w-100">Simpan</button>
                        </div>
                    </form>
                </div>
            </section>
        @endforeach
    </div>
@endsection
