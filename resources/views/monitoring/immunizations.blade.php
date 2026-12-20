@extends('layouts.app')

@section('title', 'Riwayat Imunisasi')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('monitoring.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke pemantauan
            </a>
            <h1 class="h2 mt-3 mb-1">Riwayat Imunisasi</h1>
            <p class="text-secondary mb-0">Riwayat balita dan ibu hamil ditampilkan terpisah agar identitas tidak tertukar.</p>
        </div>
    </div>

    <section class="card page-card mb-5" aria-label="Pencarian dan filter imunisasi">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('monitoring.immunizations') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-md">
                    <label for="search" class="form-label">@guest Cari imunisasi @else Cari nama, NIK, atau imunisasi @endguest</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="@guest Contoh: BCG @else Contoh: BCG atau nama peserta @endguest">
                </div>
                <div class="col-8 col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="category" class="form-label">Kategori</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Semua kategori</option>
                        <option value="balita" @selected($category === 'balita')>Balita</option>
                        <option value="ibu" @selected($category === 'ibu')>Ibu hamil</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="from" class="form-label">Dari tanggal</label>
                    <input type="date" class="form-control" id="from" name="from" value="{{ $from }}">
                </div>
                <div class="col-6 col-md-2">
                    <label for="to" class="form-label">Sampai tanggal</label>
                    <input type="date" class="form-control" id="to" name="to" value="{{ $to }}">
                </div>
                <div class="col-12 col-md-auto d-flex gap-1">
                    <button type="submit" class="btn btn-outline-success">
                        <i class="bi bi-search me-1"></i> Terapkan
                    </button>
                    @if ($search !== '' || $status !== '' || $category !== '' || $from !== null || $to !== null)
                        <a href="{{ route('monitoring.immunizations') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    @if ($category !== 'ibu')
    <section class="mb-5" aria-labelledby="child-immunizations-title">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1" id="child-immunizations-title">Riwayat Imunisasi Balita</h2>
                <p class="text-secondary mb-0">Identitas peserta berasal dari profil balita.</p>
            </div>
            @auth
            <a href="{{ route('immunizations.index') }}" class="btn btn-outline-success">Kelola data balita</a>
            @endauth
        </div>

        <div class="card page-card">
            <div class="card-body p-3 p-lg-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>@guest Profil @else Nama Anak @endguest</th>
                                @auth <th>NIK</th> @endauth
                                <th>Imunisasi</th>
                                <th>Tanggal Pemberian</th>
                                <th>Jadwal Berikutnya</th>
                                <th>Status</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($immunizations as $immunization)
                                <tr>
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
                                    <td class="text-end">
                                        <a href="{{ route('immunizations.show', $immunization) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="@auth 7 @else 6 @endauth" class="text-center text-secondary py-4">Tidak ada riwayat imunisasi balita yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $immunizations->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </section>
    @endif

    @if ($category !== 'balita')
    <section aria-labelledby="mother-immunizations-title">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1" id="mother-immunizations-title">Riwayat Imunisasi Ibu Hamil</h2>
                <p class="text-secondary mb-0">Identitas peserta berasal dari profil ibu hamil.</p>
            </div>
            @auth
            <a href="{{ route('ibu-immunizations.index') }}" class="btn btn-outline-success">Kelola data ibu</a>
            @endauth
        </div>

        <div class="card page-card">
            <div class="card-body p-3 p-lg-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>@guest Profil @else Nama Ibu @endguest</th>
                                @auth <th>NIK</th> @endauth
                                <th>Imunisasi</th>
                                <th>Jenis</th>
                                <th>Tanggal Pemberian</th>
                                <th>Jadwal Berikutnya</th>
                                <th>Status</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ibuImmunizations as $immunization)
                                <tr>
                                    <td>@guest Profil ibu terpublikasi @else {{ $immunization->ibuHamil->nama_ibu }} @endguest</td>
                                    @auth <td class="text-nowrap">{{ $immunization->ibuHamil->nik_ibu }}</td> @endauth
                                    <td>{{ $immunization->nama_imunisasi }}</td>
                                    <td>{{ $immunization->jenis_imunisasi }}</td>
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
                                    <td class="text-end">
                                        <a href="{{ route('ibu-immunizations.show', $immunization) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="@auth 8 @else 7 @endauth" class="text-center text-secondary py-4">Tidak ada riwayat imunisasi ibu yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $ibuImmunizations->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </section>
    @endif
@endsection
