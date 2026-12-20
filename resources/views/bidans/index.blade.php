@extends('layouts.app')

@section('title', 'Manajemen Data Bidan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Manajemen Data Bidan</h1>
            <p class="text-secondary mb-0">Kelola profil, legalitas, dan jadwal praktik bidan.</p>
        </div>
        @can('create', App\Models\Bidan::class)
            <a href="{{ route('bidans.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Bidan
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('bidans.index') }}" method="GET" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-md">
                    <label for="search" class="form-label">Pencarian</label>
                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Nama, nomor STR, atau tempat praktik"
                    >
                </div>
                <div class="col-6 col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (auth()->check() ? ['Aktif', 'Cuti', 'Nonaktif'] : ['Aktif'] as $option)
                            <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="tempat_praktik" class="form-label">Tempat praktik</label>
                    <select class="form-select" id="tempat_praktik" name="tempat_praktik">
                        <option value="">Semua tempat</option>
                        @foreach ($tempatPraktiks as $tempat)
                            <option value="{{ $tempat }}" @selected($tempatPraktik === $tempat)>{{ $tempat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="sort" class="form-label">Urutkan berdasarkan</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="created_at" @selected($sort === 'created_at')>Tanggal dibuat</option>
                        <option value="nama_bidan" @selected($sort === 'nama_bidan')>Nama bidan</option>
                    </select>
                </div>
                <div class="col-6 col-md-auto">
                    <label for="direction" class="form-label">Urutan</label>
                    <select class="form-select" id="direction" name="direction">
                        <option value="asc" @selected($direction === 'asc')>Naik</option>
                        <option value="desc" @selected($direction === 'desc')>Turun</option>
                    </select>
                </div>
                <div class="col-12 col-md-auto d-flex gap-2">
                    <button class="btn btn-outline-success" type="submit">
                        <i class="bi bi-search me-1"></i> Terapkan
                    </button>
                    <a href="{{ route('bidans.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nomor</th>
                            <th scope="col">Foto/Avatar</th>
                            <th scope="col">Nama Bidan</th>
                            @auth <th scope="col">Nomor STR</th> @endauth
                            <th scope="col">Tempat Praktik</th>
                            <th scope="col">Jadwal</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bidans as $bidan)
                            <tr>
                                <td>{{ $bidans->firstItem() + $loop->index }}</td>
                                <td>
                                    <img
                                        src="{{ $bidan->avatar_url }}"
                                        alt="Ilustrasi avatar bidan {{ $bidan->nama_bidan }}"
                                        class="rounded-circle object-fit-cover border border-light shadow-sm"
                                        width="48"
                                        height="48"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/bidan-default.svg') }}';"
                                    >
                                </td>
                                <td>{{ $bidan->nama_bidan }}</td>
                                @auth <td>{{ $bidan->nomor_str ?: '-' }}</td> @endauth
                                <td>{{ $bidan->tempat_praktik }}</td>
                                <td>{{ $bidan->jadwal_praktik ?: '-' }}</td>
                                <td><span class="badge {{ $bidan->status_badge_class }}">{{ $bidan->status_aktif }}</span></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('bidans.show', $bidan) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat {{ $bidan->nama_bidan }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $bidan)
                                            <a href="{{ route('bidans.edit', $bidan) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah {{ $bidan->nama_bidan }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $bidan)
                                            <form action="{{ route('bidans.destroy', $bidan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data bidan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $bidan->nama_bidan }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 8 @else 7 @endauth" class="text-center text-secondary py-5">Data bidan tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bidans->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
