@extends('layouts.app')
@section('title', 'Data Ibu Hamil')
@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Data Ibu Hamil</h1>
            <p class="text-secondary mb-0">@guest Lihat profil yang telah disetujui untuk pemantauan publik. @else Kelola data dan pantau perkembangan kehamilan. @endguest</p>
        </div>
        @can('create', App\Models\IbuHamil::class)
            <a href="{{ route('ibu-hamils.create') }}" class="btn btn-gizimoo"><i class="bi bi-plus-lg me-1"></i> Tambah Ibu Hamil</a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('ibu-hamils.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-4">
                    <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="@guest Cari nama ibu @else Cari nama ibu atau NIK @endguest">
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="status" aria-label="Filter status">
                        <option value="">Semua status</option>
                        @foreach(['Hamil', 'Melahirkan', 'Selesai'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="kehamilan_ke" value="{{ $kehamilanKe ?: '' }}" min="1" max="20" placeholder="Urutan kehamilan">
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="sort" aria-label="Urutkan">
                        <option value="">Terbaru</option>
                        <option value="nama_ibu" @selected($sort === 'nama_ibu')>Nama ibu</option>
                        <option value="usia_kehamilan" @selected($sort === 'usia_kehamilan')>Usia kehamilan terlama</option>
                        <option value="hpl" @selected($sort === 'hpl')>HPL</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-outline-success flex-grow-1"><i class="bi bi-search"></i></button>
                    @if ($search !== '' || $status !== '' || $kehamilanKe > 0 || $sort !== '')
                        <a href="{{ route('ibu-hamils.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            @auth <th>NIK</th> @endauth
                            <th>@guest Profil @else Nama Ibu @endguest</th>
                            @auth <th>Tanggal Lahir</th><th>Usia</th><th>HPHT</th><th>HPL</th> @endauth
                            @auth <th>BB Terakhir</th><th>Pemeriksaan Terakhir</th> @endauth
                            <th>Usia Kehamilan</th><th>Status</th><th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ibuHamils as $ibuHamil)
                            @php $latestRecord = $ibuHamil->ibuGrowthRecords->first(); @endphp
                            <tr>
                                <td>{{ $ibuHamils->firstItem() + $loop->index }}</td>
                                @auth <td class="text-nowrap">{{ $ibuHamil->nik_ibu }}</td> @endauth
                                <td>
                                    @guest
                                        {{ $ibuHamil->posyandu?->code === \App\Models\Posyandu::SIMULATION_CODE ? $ibuHamil->nama_ibu : 'Profil ibu terpublikasi' }}
                                    @else
                                        {{ $ibuHamil->nama_ibu }}
                                    @endguest
                                </td>
                                @auth
                                <td class="text-nowrap">{{ $ibuHamil->tanggal_lahir->format('d-m-Y') }}</td>
                                <td>{{ $ibuHamil->umur }}</td>
                                <td class="text-nowrap">{{ $ibuHamil->hpht->format('d-m-Y') }}</td>
                                <td class="text-nowrap">{{ $ibuHamil->hpl->format('d-m-Y') }}</td>
                                @endauth
                                <td>{{ $ibuHamil->usia_kehamilan }}</td>
                                @auth
                                <td class="text-nowrap">
                                    {{ $latestRecord?->berat_badan !== null ? number_format((float) $latestRecord->berat_badan, 2, ',', '.').' kg' : 'Data belum tersedia' }}
                                </td>
                                <td class="text-nowrap">{{ $latestRecord?->tanggal_pemeriksaan?->format('d-m-Y') ?: 'Data belum tersedia' }}</td>
                                @endauth
                                <td>
                                    @php
                                        $statusClass = match ($ibuHamil->status_kehamilan) {
                                            'Hamil' => 'success',
                                            'Melahirkan' => 'warning',
                                            'Selesai' => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $statusClass }}">{{ $ibuHamil->status_kehamilan }}</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('ibu-hamils.show', $ibuHamil) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat @guest profil ibu terpublikasi @else {{ $ibuHamil->nama_ibu }} @endguest"><i class="bi bi-eye"></i></a>
                                        @can('update', $ibuHamil)
                                            <a href="{{ route('ibu-hamils.edit', $ibuHamil) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah {{ $ibuHamil->nama_ibu }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete', $ibuHamil)
                                            <form action="{{ route('ibu-hamils.destroy', $ibuHamil) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ibu hamil ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $ibuHamil->nama_ibu }}"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="@auth 13 @else 5 @endauth" class="text-center text-secondary py-5">Data ibu hamil tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $ibuHamils->links('pagination::bootstrap-5') }}</div>
        </div>
    </section>
@endsection
