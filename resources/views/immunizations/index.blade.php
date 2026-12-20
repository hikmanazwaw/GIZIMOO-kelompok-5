@extends('layouts.app')

@section('title', 'Riwayat Imunisasi')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Riwayat Imunisasi</h1>
            <p class="text-secondary mb-0">Kelola riwayat pemberian dan jadwal imunisasi balita.</p>
        </div>
        @can('create', App\Models\Immunization::class)
            <a href="{{ route('immunizations.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Imunisasi
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('immunizations.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md">
                    <label class="visually-hidden" for="search">@guest Cari nama imunisasi atau tanggal @else Cari nama, NIK, imunisasi, atau tanggal @endguest</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="@guest Cari imunisasi @else Cari nama anak, NIK, atau imunisasi @endguest">
                </div>
                <div class="col-sm-6 col-md-auto">
                    <label class="visually-hidden" for="status">Filter status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (['Sudah Diberikan', 'Terjadwal', 'Terlambat'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <label class="visually-hidden" for="jenis_imunisasi">Filter jenis</label>
                    <select class="form-select" id="jenis_imunisasi" name="jenis_imunisasi">
                        <option value="">Semua jenis</option>
                        @foreach ($jenisOptions as $jenisOption)
                            <option value="{{ $jenisOption }}" @selected($jenis === $jenisOption)>{{ $jenisOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <label class="visually-hidden" for="sort">Urutkan</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="pemberian" @selected($sort !== 'jadwal')>Tanggal pemberian</option>
                        <option value="jadwal" @selected($sort === 'jadwal')>Jadwal berikutnya</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <button class="btn btn-outline-success" type="submit"><i class="bi bi-search me-1"></i> Terapkan</button>
                    @if ($search !== '' || $status !== '' || $jenis !== '' || $sort !== '')
                        <a href="{{ route('immunizations.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">@guest Profil @else Nama Anak @endguest</th>
                            @auth <th scope="col">NIK</th> @endauth
                            <th scope="col">Nama Imunisasi</th>
                            <th scope="col">Tanggal Pemberian</th>
                            <th scope="col">Jadwal Berikutnya</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($immunizations as $immunization)
                            <tr>
                                <td>{{ $immunizations->firstItem() + $loop->index }}</td>
                                <td>@guest Profil balita terpublikasi @else {{ $immunization->balita->nama_anak }} @endguest</td>
                                @auth <td class="text-nowrap">{{ $immunization->balita->nik_anak }}</td> @endauth
                                <td>{{ $immunization->nama_imunisasi }}</td>
                                <td class="text-nowrap">{{ $immunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</td>
                                <td class="text-nowrap">{{ $immunization->tanggal_imunisasi_berikutnya?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($immunization->status === 'Sudah Diberikan')
                                        <span class="badge text-bg-success">{{ $immunization->status }}</span>
                                    @elseif ($immunization->status === 'Terjadwal')
                                        <span class="badge text-bg-primary">{{ $immunization->status }}</span>
                                    @else
                                        <span class="badge text-bg-danger">{{ $immunization->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('immunizations.show', $immunization) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat imunisasi {{ $immunization->nama_imunisasi }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $immunization)
                                            <a href="{{ route('immunizations.edit', $immunization) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah imunisasi {{ $immunization->nama_imunisasi }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $immunization)
                                            <form action="{{ route('immunizations.destroy', $immunization) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat imunisasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus imunisasi {{ $immunization->nama_imunisasi }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 8 @else 7 @endauth" class="text-center text-secondary py-5">
                                    {{ $search !== '' || $status !== '' || $jenis !== '' ? 'Riwayat imunisasi tidak ditemukan.' : 'Belum ada riwayat imunisasi.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $immunizations->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
