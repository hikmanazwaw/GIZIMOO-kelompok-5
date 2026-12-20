@extends('layouts.app')

@section('title', 'Catatan Gizi Ibu Hamil')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Catatan Gizi Ibu Hamil</h1>
            <p class="text-secondary mb-0">Pantau pemeriksaan gizi, LiLA, dan pemberian TTD ibu hamil.</p>
        </div>
        @can('create', App\Models\IbuGrowthRecord::class)
            <a href="{{ route('ibu-growth-records.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Catatan Gizi
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('ibu-growth-records.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md">
                    <label class="visually-hidden" for="search">@guest Cari tanggal pemeriksaan @else Cari nama ibu atau NIK @endguest</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="@guest YYYY-MM-DD @else Cari nama ibu atau NIK @endguest">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label class="visually-hidden" for="start_date">Dari tanggal pemeriksaan</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" aria-label="Dari tanggal pemeriksaan">
                </div>
                <div class="col-sm-6 col-md-2">
                    <label class="visually-hidden" for="end_date">Sampai tanggal pemeriksaan</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" aria-label="Sampai tanggal pemeriksaan">
                </div>
                <div class="col-sm-6 col-md-auto">
                    <select class="form-select" name="status" aria-label="Filter status gizi">
                        <option value="">Semua status gizi</option>
                        @foreach (['Normal', 'Risiko KEK', 'KEK'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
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
                        <option value="tanggal_terbaru" @selected($sort === 'tanggal_terbaru')>Tanggal terbaru</option>
                        <option value="tanggal_terlama" @selected($sort === 'tanggal_terlama')>Tanggal terlama</option>
                        <option value="berat_tertinggi" @selected($sort === 'berat_tertinggi')>Berat tertinggi</option>
                        <option value="berat_terendah" @selected($sort === 'berat_terendah')>Berat terendah</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto d-flex gap-1">
                    <button type="submit" class="btn btn-outline-success"><i class="bi bi-search"></i></button>
                    @if ($search !== '' || $status !== '' || $ibuHamilId > 0 || $sort !== '' || $startDate !== '' || $endDate !== '')
                        <a href="{{ route('ibu-growth-records.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Tanggal Pemeriksaan</th>
                            <th>Usia Kehamilan</th>
                            <th>Berat Badan (kg)</th>
                            <th>LiLA (cm)</th>
                            <th>TTD</th>
                            <th>Status Gizi</th>
                            @auth <th>Catatan</th> @endauth
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ibuGrowthRecords as $record)
                            <tr>
                                <td>{{ $ibuGrowthRecords->firstItem() + $loop->index }}</td>
                                <td>@guest Profil ibu terpublikasi @else {{ $record->ibuHamil->nama_ibu }} @endguest</td>
                                @auth <td class="text-nowrap">{{ $record->ibuHamil->nik_ibu }}</td> @endauth
                                <td class="text-nowrap">{{ $record->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $record->usia_kehamilan ?? '-' }}</td>
                                <td>{{ number_format((float) $record->berat_badan, 2, ',', '.') }}</td>
                                <td>{{ number_format((float) $record->lingkar_lengan_atas, 1, ',', '.') }}</td>
                                <td>{{ $record->pemberian_ttd_text }}</td>
                                <td>
                                    @if ($record->status_gizi === 'Normal')
                                        <span class="badge bg-success">{{ $record->status_gizi }}</span>
                                    @elseif ($record->status_gizi === 'Risiko KEK')
                                        <span class="badge bg-warning text-dark">{{ $record->status_gizi }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ $record->status_gizi }}</span>
                                    @endif
                                </td>
                                @auth <td class="text-secondary" style="max-width: 240px">{{ $record->catatan ?: '-' }}</td> @endauth
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('ibu-growth-records.show', $record) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat catatan gizi @guest profil ibu terpublikasi @else {{ $record->ibuHamil->nama_ibu }} @endguest">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $record)
                                            <a href="{{ route('ibu-growth-records.edit', $record) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah catatan gizi @guest profil ibu terpublikasi @else {{ $record->ibuHamil->nama_ibu }} @endguest">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $record)
                                            <form action="{{ route('ibu-growth-records.destroy', $record) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan gizi ibu hamil ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus catatan gizi @guest profil ibu terpublikasi @else {{ $record->ibuHamil->nama_ibu }} @endguest">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 11 @else 9 @endauth" class="text-center text-secondary py-5">Data catatan gizi ibu hamil tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $ibuGrowthRecords->links('pagination::bootstrap-5') }}</div>
        </div>
    </section>
@endsection
