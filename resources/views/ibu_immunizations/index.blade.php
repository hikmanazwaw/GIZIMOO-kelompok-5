@extends('layouts.app')

@section('title', 'Imunisasi Ibu Hamil')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Imunisasi Ibu Hamil</h1>
            <p class="text-secondary mb-0">Kelola riwayat pemberian dan jadwal imunisasi ibu hamil.</p>
        </div>
        @can('create', App\Models\IbuImmunization::class)
            <a href="{{ route('ibu-immunizations.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Imunisasi
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('ibu-immunizations.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md">
                    <label class="visually-hidden" for="search">@guest Cari imunisasi @else Cari nama ibu, NIK, atau nama imunisasi @endguest</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="@guest Cari imunisasi @else Cari nama ibu, NIK, atau imunisasi @endguest">
                </div>
                <div class="col-sm-6 col-md-auto">
                    <select class="form-select" name="status" aria-label="Filter status">
                        <option value="">Semua status</option>
                        @foreach (['Sudah Diberikan', 'Terjadwal', 'Terlambat'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <select class="form-select" name="jenis_imunisasi" aria-label="Filter jenis">
                        <option value="">Semua jenis</option>
                        @foreach ($jenisOptions as $jenisOption)
                            <option value="{{ $jenisOption }}" @selected($jenis === $jenisOption)>{{ $jenisOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <select class="form-select" name="ibu_hamil_id" aria-label="Filter ibu hamil">
                        <option value="">Semua ibu hamil</option>
                        @foreach ($ibuHamils as $ibuHamil)
                            <option value="{{ $ibuHamil->id }}" @selected($ibuHamilId === $ibuHamil->id)>
                                @guest Profil ibu terpublikasi @else {{ $ibuHamil->nama_ibu }} — {{ $ibuHamil->nik_ibu }} @endguest
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto">
                    <select class="form-select" name="sort" aria-label="Urutkan">
                        <option value="">Terbaru</option>
                        <option value="nama_ibu" @selected($sort === 'nama_ibu')>Nama ibu</option>
                        <option value="nama_imunisasi" @selected($sort === 'nama_imunisasi')>Nama imunisasi</option>
                        <option value="tanggal_pemberian" @selected($sort === 'tanggal_pemberian')>Tanggal pemberian</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto d-flex gap-1">
                    <button type="submit" class="btn btn-outline-success"><i class="bi bi-search"></i></button>
                    @if ($search !== '' || $status !== '' || $jenis !== '' || $ibuHamilId > 0 || $sort !== '')
                        <a href="{{ route('ibu-immunizations.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>@guest Profil @else Nama Ibu @endguest</th>
                            @auth <th>NIK Ibu</th> @endauth
                            <th>Nama Imunisasi</th>
                            <th>Jenis Imunisasi</th>
                            <th>Tanggal Pemberian</th>
                            <th>Usia Kehamilan</th>
                            <th>Jadwal Berikutnya</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ibuImmunizations as $ibuImmunization)
                            <tr>
                                <td>{{ $ibuImmunizations->firstItem() + $loop->index }}</td>
                                <td>@guest Profil ibu terpublikasi @else {{ $ibuImmunization->ibuHamil->nama_ibu }} @endguest</td>
                                @auth <td class="text-nowrap">{{ $ibuImmunization->ibuHamil->nik_ibu }}</td> @endauth
                                <td>{{ $ibuImmunization->nama_imunisasi }}</td>
                                <td>{{ $ibuImmunization->jenis_imunisasi }}</td>
                                <td class="text-nowrap">{{ $ibuImmunization->tanggal_pemberian?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $ibuImmunization->usia_kehamilan_saat_imunisasi ?? '-' }}</td>
                                <td class="text-nowrap">{{ $ibuImmunization->tanggal_imunisasi_berikutnya?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($ibuImmunization->status === 'Sudah Diberikan')
                                        <span class="badge text-bg-success">{{ $ibuImmunization->status }}</span>
                                    @elseif ($ibuImmunization->status === 'Terjadwal')
                                        <span class="badge text-bg-primary">{{ $ibuImmunization->status }}</span>
                                    @else
                                        <span class="badge text-bg-danger">{{ $ibuImmunization->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('ibu-immunizations.show', $ibuImmunization) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat imunisasi {{ $ibuImmunization->nama_imunisasi }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $ibuImmunization)
                                            <a href="{{ route('ibu-immunizations.edit', $ibuImmunization) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah imunisasi {{ $ibuImmunization->nama_imunisasi }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $ibuImmunization)
                                            <form action="{{ route('ibu-immunizations.destroy', $ibuImmunization) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat imunisasi ibu hamil ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus imunisasi {{ $ibuImmunization->nama_imunisasi }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 10 @else 9 @endauth" class="text-center text-secondary py-5">Data imunisasi ibu hamil tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $ibuImmunizations->links('pagination::bootstrap-5') }}</div>
        </div>
    </section>
@endsection
