@extends('layouts.app')

@section('title', 'Profil Balita')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Profil Balita</h1>
            <p class="text-secondary mb-0">@guest Lihat profil yang telah disetujui untuk pemantauan publik. @else Kelola data dan pantau usia balita. @endguest</p>
        </div>
        @can('create', App\Models\Balita::class)
            <a href="{{ route('balita.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Balita
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            @auth
            <form action="{{ route('balita.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col">
                    <label class="visually-hidden" for="search">@guest Cari nomor profil @else Cari nama atau NIK @endguest</label>
                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="@guest Cari nomor profil @else Cari nama anak atau NIK @endguest"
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
            @endauth

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            @auth
                            <th scope="col">NIK Anak</th>
                            @endauth
                            <th scope="col">@guest Profil @else Nama Anak @endguest</th>
                            <th scope="col">Jenis Kelamin</th>
                            @auth
                            <th scope="col">Tanggal Lahir</th>
                            @endauth
                            <th scope="col">Usia</th>
                            @auth
                            <th scope="col">Nama Ibu</th>
                            @endauth
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($balitas as $balita)
                            <tr>
                                @auth
                                <td class="text-nowrap">{{ $balita->nik_anak }}</td>
                                @endauth
                                <td>
                                    @guest
                                        {{ $balita->posyandu?->code === \App\Models\Posyandu::SIMULATION_CODE ? $balita->nama_anak : 'Profil balita terpublikasi' }}
                                    @else
                                        {{ $balita->nama_anak }}
                                    @endguest
                                </td>
                                <td>{{ $balita->jenis_kelamin }}</td>
                                @auth
                                <td class="text-nowrap">{{ $balita->tanggal_lahir->format('d-m-Y') }}</td>
                                @endauth
                                <td>{{ $balita->umur }}</td>
                                @auth
                                <td>{{ $balita->nama_ibu }}</td>
                                @endauth
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('balita.show', $balita) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat @guest profil balita terpublikasi @else {{ $balita->nama_anak }} @endguest">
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
                                <td colspan="@auth 7 @else 4 @endauth" class="text-center text-secondary py-5">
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
