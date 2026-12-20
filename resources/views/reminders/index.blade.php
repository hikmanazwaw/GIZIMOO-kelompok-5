@extends('layouts.app')

@section('title', 'Pengingat Imunisasi')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill text-bg-success mb-2">Layanan Posyandu</span>
            <h1 class="h2 mb-1">Pengingat Imunisasi</h1>
            <p class="text-secondary mb-0">Pantau jadwal, status pemberian, dan riwayat kesehatan ibu serta anak.</p>
        </div>
        @auth
        @if (auth()->user()->isAdmin() || auth()->user()->isKader())
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('immunizations.create') }}" class="btn btn-gizimoo">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Jadwal Balita
                </a>
                <a href="{{ route('ibu-immunizations.create') }}" class="btn btn-outline-success">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Jadwal Ibu
                </a>
            </div>
        @endif
        @endauth
    </div>

    <section class="row g-3 mb-4" aria-label="Ringkasan jadwal imunisasi">
        @foreach ($statistics as $statistic)
            <div class="col-6 col-md-4 col-xl">
                <article class="card page-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <span class="rounded-circle bg-{{ $statistic['tone'] }}-subtle text-{{ $statistic['tone'] }} d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                            <i class="bi {{ $statistic['icon'] }} fs-5" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="h4 fw-bold mb-0">{{ $statistic['count'] }}</div>
                            <div class="small text-secondary">{{ $statistic['label'] }}</div>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    @if ($upcomingNotifications->isNotEmpty())
        <section class="alert alert-primary d-flex gap-3 align-items-start" aria-labelledby="upcoming-notifications-title">
            <i class="bi bi-bell-fill fs-5" aria-hidden="true"></i>
            <div>
                <h2 class="h6 fw-bold mb-1" id="upcoming-notifications-title">Pengingat jadwal akan datang</h2>
                <ul class="mb-0 ps-3">
                    @foreach ($upcomingNotifications as $notification)
                        <li>
                            <strong>{{ $notification->nama_peserta }}</strong> — {{ $notification->jenis }}
                            pada {{ $notification->tanggal_jadwal_tampil }}
                            @if ($notification->days_until === 0)
                                (hari ini)
                            @else
                                ({{ $notification->days_until }} hari lagi)
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($overdueNotifications->isNotEmpty())
        <section class="alert alert-danger d-flex gap-3 align-items-start" aria-labelledby="overdue-notifications-title">
            <i class="bi bi-exclamation-circle-fill fs-5" aria-hidden="true"></i>
            <div>
                <h2 class="h6 fw-bold mb-1" id="overdue-notifications-title">Jadwal terlewat</h2>
                <ul class="mb-0 ps-3">
                    @foreach ($overdueNotifications as $notification)
                        <li>{{ $notification->nama_peserta }} — {{ $notification->jenis }} (jadwal {{ $notification->tanggal_jadwal_tampil }})</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @php
        $tabs = [
            'all' => 'Semua Pengingat',
            'balita' => 'Imunisasi Balita',
            'ibu' => 'Imunisasi Ibu',
            'history' => 'Riwayat Imunisasi',
        ];
    @endphp

    <section class="card page-card" aria-label="Daftar dan filter pengingat">
        <div class="card-header bg-white border-0 pt-3 px-3 px-lg-4">
            <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-auto">
                @foreach ($tabs as $tabKey => $tabLabel)
                    <li class="nav-item">
                        <a class="nav-link text-nowrap {{ $tab === $tabKey ? 'active fw-semibold' : '' }}" href="{{ route('reminders.index', ['tab' => $tabKey]) }}">
                            {{ $tabLabel }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('reminders.index') }}" method="GET" class="row g-2 align-items-end mb-4">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-12 col-lg">
                    <label for="search" class="form-label">@guest Cari imunisasi @else Cari nama, NIK, atau imunisasi @endguest</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="@guest Contoh: BCG @else Contoh: BCG atau nama peserta @endguest">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (['Jadwal Akan Datang', 'Sudah Diberikan', 'Terlewat', 'Belum Dijadwalkan'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="start_date" class="form-label">Dari tanggal</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="end_date" class="form-label">Sampai tanggal</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                </div>
                <div class="col-6 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-success">
                        <i class="bi bi-search me-1" aria-hidden="true"></i> Terapkan
                    </button>
                    @if ($search !== '' || $status !== '' || $startDate !== '' || $endDate !== '')
                        <a href="{{ route('reminders.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Usia / Kehamilan</th>
                            <th>Imunisasi / Dosis</th>
                            <th>Jadwal / Pemberian</th>
                            <th>Posyandu / Fasilitas</th>
                            <th>Status</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reminders as $reminder)
                            @php
                                $statusClass = match ($reminder->display_status) {
                                    'Sudah Diberikan' => 'success',
                                    'Jadwal Akan Datang' => 'primary',
                                    'Terlewat' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    <div class="fw-semibold">{{ $reminder->nama_peserta }}</div>
                                    <div class="small text-secondary">
                                        {{ $reminder->category_label }}
                                        @auth · NIK {{ $reminder->nik }} @endauth
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ $reminder->umur }}</div>
                                    @auth
                                        <div class="small text-secondary">Lahir {{ $reminder->tanggal_lahir_tampil }}</div>
                                    @endauth
                                    @if ($reminder->kategori === 'ibu')
                                        <div class="small text-secondary">
                                            {{ $reminder->status_kehamilan }}
                                            @if ($reminder->usia_kehamilan)
                                                · {{ $reminder->usia_kehamilan }}
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $reminder->jenis }}</div>
                                    <div class="small text-secondary">
                                        {{ $reminder->dosis ? 'Dosis '.$reminder->dosis : 'Dosis belum dicatat' }}
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ $reminder->tanggal_jadwal_tampil ?? 'Belum dijadwalkan' }}</div>
                                    <div class="small text-secondary">
                                        Diberikan: {{ $reminder->tanggal_pemberian_tampil ?? '—' }}
                                    </div>
                                </td>
                                <td>{{ $reminder->lokasi ?: 'Belum ditentukan' }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $statusClass }}">{{ $reminder->display_status }}</span>
                                    @if ($reminder->display_status === 'Jadwal Akan Datang')
                                        <span class="d-block small text-secondary mt-1">Belum diberikan</span>
                                    @endif
                                </td>
                                <td>
                                    @auth
                                        @if (auth()->user()->isAdmin() || auth()->user()->isKader())
                                        <div class="d-flex justify-content-end flex-wrap gap-1">
                                            <a href="{{ $reminder->edit_url }}" class="btn btn-sm btn-outline-secondary" aria-label="Edit jadwal {{ $reminder->jenis }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            @if ($reminder->tanggal_pemberian === null && $reminder->tanggal_jadwal !== null && $reminder->display_status !== 'Sudah Diberikan')
                                                <form action="{{ $reminder->complete_url }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" aria-label="Tandai {{ $reminder->jenis }} sudah diberikan">
                                                        <i class="bi bi-check-lg" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ $reminder->delete_url }}" method="POST" onsubmit="return confirm('Hapus jadwal atau riwayat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus jadwal {{ $reminder->jenis }}">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    <i class="bi bi-calendar2-x fs-3 d-block mb-2" aria-hidden="true"></i>
                                    Belum ada jadwal yang cocok. Tambahkan jadwal dari profil balita atau ibu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $reminders->links('pagination::bootstrap-5') }}</div>
        </div>
    </section>

    <p class="small text-secondary mt-3 mb-0">
        Pengingat ditampilkan di halaman ini sesuai rentang pilihan. Jadwal imunisasi ibu dan vaksinasi lain harus ditetapkan berdasarkan riwayat pelayanan serta rekomendasi tenaga kesehatan.
    </p>
    <p class="small text-secondary mt-2 mb-0">
        Data jadwal dan riwayat imunisasi yang ditampilkan merupakan data simulasi untuk keperluan demonstrasi dan pengujian sistem.
    </p>
@endsection
