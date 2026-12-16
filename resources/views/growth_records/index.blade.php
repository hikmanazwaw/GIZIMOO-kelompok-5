@extends('layouts.app')

@section('title', 'Catatan Gizi')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Catatan Gizi</h1>
            <p class="text-secondary mb-0">Kelola hasil pemeriksaan pertumbuhan balita.</p>
        </div>
        <a href="{{ route('growth-records.create') }}" class="btn btn-gizimoo">
            <i class="bi bi-plus-lg me-1"></i> Tambah Catatan
        </a>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('growth-records.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col">
                    <label class="visually-hidden" for="search">Cari nama, NIK, atau tanggal pemeriksaan</label>
                    <input
                        type="search"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama anak, NIK, atau YYYY-MM-DD"
                    >
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-success" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('growth-records.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama Anak</th>
                            <th scope="col">NIK</th>
                            <th scope="col">Tanggal Pemeriksaan</th>
                            <th scope="col">Berat Badan</th>
                            <th scope="col">Tinggi Badan</th>
                            <th scope="col">Status Gizi</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($growthRecords as $growthRecord)
                            <tr>
                                <td>{{ $growthRecords->firstItem() + $loop->index }}</td>
                                <td>{{ $growthRecord->balita->nama_anak }}</td>
                                <td class="text-nowrap">{{ $growthRecord->balita->nik_anak }}</td>
                                <td class="text-nowrap">{{ $growthRecord->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $growthRecord->berat_badan }} kg</td>
                                <td>{{ $growthRecord->tinggi_badan }} cm</td>
                                <td>{{ $growthRecord->status_gizi }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-1">
                                        <a href="{{ route('growth-records.show', $growthRecord) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat catatan {{ $growthRecord->balita->nama_anak }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('growth-records.edit', $growthRecord) }}" class="btn btn-sm btn-outline-primary" aria-label="Ubah catatan {{ $growthRecord->balita->nama_anak }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('growth-records.destroy', $growthRecord) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan gizi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus catatan {{ $growthRecord->balita->nama_anak }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-5">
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
