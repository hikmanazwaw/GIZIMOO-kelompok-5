@extends('layouts.app')

@section('title', 'Catatan Gizi')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Catatan Gizi</h1>
            <p class="text-secondary mb-0">Kelola hasil pemeriksaan pertumbuhan balita.</p>
        </div>
        @can('create', App\Models\GrowthRecord::class)
            <a href="{{ route('growth-records.create') }}" class="btn btn-gizimoo">
                <i class="bi bi-plus-lg me-1"></i> Tambah Catatan
            </a>
        @endcan
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('growth-records.index') }}" method="GET" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-md">
                    <label class="visually-hidden" for="search">@guest Cari tanggal pemeriksaan @else Cari nama, NIK, atau tanggal pemeriksaan @endguest</label>
                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="@guest YYYY-MM-DD @else Cari nama anak, NIK, atau YYYY-MM-DD @endguest"
                    >
                </div>
                <div class="col-8 col-md-3">
                    <label class="visually-hidden" for="status">Filter status gizi</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status gizi</option>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="start_date">Dari tanggal</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="end_date">Sampai tanggal</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-4 col-md-auto d-flex gap-1">
                    <button class="btn btn-outline-success" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '' || $status !== '' || $startDate !== '' || $endDate !== '')
                        <a href="{{ route('growth-records.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th scope="col">Tanggal Pemeriksaan</th>
                            <th scope="col">Berat Badan</th>
                            <th scope="col">Tinggi Badan</th>
                            <th scope="col">Status Gizi</th>
                            @auth <th scope="col">Catatan</th> @endauth
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($growthRecords as $growthRecord)
                            <tr>
                                <td>{{ $growthRecords->firstItem() + $loop->index }}</td>
                                <td>@guest Profil balita terpublikasi @else {{ $growthRecord->balita->nama_anak }} @endguest</td>
                                @auth <td class="text-nowrap">{{ $growthRecord->balita->nik_anak }}</td> @endauth
                                <td class="text-nowrap">{{ $growthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $growthRecord->berat_badan }} kg</td>
                                <td>{{ $growthRecord->tinggi_badan }} cm</td>
                                <td>
                                    @php
                                        $statusClass = match ($growthRecord->status_gizi) {
                                            'Gizi Baik' => 'success',
                                            'Gizi Kurang' => 'warning',
                                            'Gizi Buruk' => 'danger',
                                            'Gizi Lebih' => 'primary',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $statusClass }}">{{ $growthRecord->status_gizi }}</span>
                                </td>
                                @auth <td class="text-secondary" style="max-width: 240px">{{ $growthRecord->catatan ?: '-' }}</td> @endauth
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('growth-records.show', $growthRecord) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat catatan @guest profil balita terpublikasi @else {{ $growthRecord->balita->nama_anak }} @endguest">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @can('update', $growthRecord)
                                            <a href="{{ route('growth-records.edit', $growthRecord) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah catatan @guest profil balita terpublikasi @else {{ $growthRecord->balita->nama_anak }} @endguest">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $growthRecord)
                                            <form action="{{ route('growth-records.destroy', $growthRecord) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan gizi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus catatan @guest profil balita terpublikasi @else {{ $growthRecord->balita->nama_anak }} @endguest">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="@auth 9 @else 7 @endauth" class="text-center text-secondary py-5">
                                    {{ $search !== '' ? 'Catatan gizi tidak ditemukan.' : 'Belum ada catatan gizi.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $growthRecords->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection
