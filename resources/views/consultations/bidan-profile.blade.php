@extends('layouts.app')

@section('title', 'Profil Bidan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('consultations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke konsultasi
        </a>
        <h1 class="h2 mt-3 mb-1">Profil Bidan</h1>
        <p class="text-secondary mb-0">Perbarui informasi publik. Legalitas dan status akun tetap dikelola administrator.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('bidan-profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img
                        src="{{ $bidan->avatar_url }}"
                        alt="Avatar {{ $bidan->nama_bidan }}"
                        class="rounded-circle object-fit-cover border"
                        width="80"
                        height="80"
                        onerror="this.onerror=null;this.src='{{ asset('images/bidan-default.svg') }}';"
                    >
                    <div>
                        <label for="foto" class="form-label">Foto profil</label>
                        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror">
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama_bidan" class="form-label">Nama bidan</label>
                        <input id="nama_bidan" name="nama_bidan" value="{{ old('nama_bidan', $bidan->nama_bidan) }}" maxlength="100" class="form-control @error('nama_bidan') is-invalid @enderror" required>
                        @error('nama_bidan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="no_telepon" class="form-label">Nomor telepon</label>
                        <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $bidan->no_telepon) }}" maxlength="20" class="form-control @error('no_telepon') is-invalid @enderror" required>
                        @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">Email kontak</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $bidan->email) }}" maxlength="100" class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="tempat_praktik" class="form-label">Wilayah/tempat praktik</label>
                        <input id="tempat_praktik" name="tempat_praktik" value="{{ old('tempat_praktik', $bidan->tempat_praktik) }}" maxlength="100" class="form-control @error('tempat_praktik') is-invalid @enderror" required>
                        @error('tempat_praktik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $bidan->alamat) }}</textarea>
                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="jadwal_praktik" class="form-label">Informasi jadwal praktik</label>
                        <input id="jadwal_praktik" name="jadwal_praktik" value="{{ old('jadwal_praktik', $bidan->jadwal_praktik) }}" maxlength="150" class="form-control @error('jadwal_praktik') is-invalid @enderror">
                        @error('jadwal_praktik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Slot konsultasi harus dibuat terpisah pada menu Ketersediaan.</div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-gizimoo">Simpan Profil</button>
                    <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
