@extends('layouts.app')

@section('title', 'Tambah Data Bidan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('bidans.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
        <h1 class="h2 mt-3 mb-1">Tambah Data Bidan</h1>
        <p class="text-secondary mb-0">Lengkapi profil, legalitas, dan informasi praktik bidan.</p>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('bidans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_bidan" class="form-label">Nama Bidan</label>
                        <input type="text" class="form-control @error('nama_bidan') is-invalid @enderror" id="nama_bidan" name="nama_bidan" value="{{ old('nama_bidan') }}" maxlength="100" required>
                        @error('nama_bidan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="no_telepon" class="form-label">No. Telepon/WA</label>
                        <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" maxlength="20" required>
                        @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nomor_str" class="form-label">Nomor STR</label>
                        <input type="text" class="form-control @error('nomor_str') is-invalid @enderror" id="nomor_str" name="nomor_str" value="{{ old('nomor_str') }}" maxlength="30">
                        @error('nomor_str')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nomor_sipb" class="form-label">Nomor SIPB</label>
                        <input type="text" class="form-control @error('nomor_sipb') is-invalid @enderror" id="nomor_sipb" name="nomor_sipb" value="{{ old('nomor_sipb') }}" maxlength="30">
                        @error('nomor_sipb')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" maxlength="100">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tempat_praktik" class="form-label">Tempat Praktik</label>
                        <input type="text" class="form-control @error('tempat_praktik') is-invalid @enderror" id="tempat_praktik" name="tempat_praktik" value="{{ old('tempat_praktik') }}" maxlength="100" required>
                        @error('tempat_praktik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jadwal_praktik" class="form-label">Jadwal Praktik</label>
                        <input type="text" class="form-control @error('jadwal_praktik') is-invalid @enderror" id="jadwal_praktik" name="jadwal_praktik" value="{{ old('jadwal_praktik') }}" maxlength="150" placeholder="Senin - Jumat, 08.00 - 14.00 WIB">
                        @error('jadwal_praktik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status_aktif" class="form-label">Status Aktif</label>
                        <select class="form-select @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" required>
                            @foreach (['Aktif', 'Cuti', 'Nonaktif'] as $status)
                                <option value="{{ $status }}" @selected(old('status_aktif', 'Aktif') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status_aktif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="foto" class="form-label">Upload Foto</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP; maksimal 2 MB.</div>
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Kosongkan untuk membuat avatar ilustrasi bidan otomatis berdasarkan ID bidan.</div>
                    </div>
                    <div class="col-12">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
                        @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-gizimoo">Simpan Data Bidan</button>
                    <a href="{{ route('bidans.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </section>
@endsection
