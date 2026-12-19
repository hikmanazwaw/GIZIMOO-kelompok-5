@extends('layouts.app')

@section('title', 'Profil Balita')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Profil Balita</h1>
            <p class="text-secondary mb-0">Kelola data dan pantau usia balita.</p>
        </div>
        @can('create', App\Models\Balita::class)
            <a href="{{ route('balita.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Balita
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('balita.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col">
                    <label class="visually-hidden" for="search">Cari nama atau NIK</label>
                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama anak atau NIK"
                    >
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-success" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('balita.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">NIK Anak</th>
                            <th scope="col">Nama Anak</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">Tanggal Lahir</th>
                            <th scope="col">Usia</th>
                            <th scope="col">Nama Ibu</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balitas as $balita)
                            <tr>
                                <td class="text-nowrap">{{ $balita->nik_anak }}</td>
                                <td>{{ $balita->nama_anak }}</td>
                                <td>{{ $balita->jenis_kelamin }}</td>
                                <td class="text-nowrap">{{ $balita->tanggal_lahir->format('d-m-Y') }}</td>
                                <td>{{ $balita->umur }}</td>
                                <td>{{ $balita->nama_ibu }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('balita.show', $balita) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat {{ $balita->nama_anak }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $balita)
                                            <a href="{{ route('balita.edit', $balita) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah {{ $balita->nama_anak }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $balita)
                                            <form action="{{ route('balita.destroy', $balita) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus profil balita ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $balita->nama_anak }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    {{ $search !== '' ? 'Data balita tidak ditemukan.' : 'Belum ada data balita.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $balitas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
