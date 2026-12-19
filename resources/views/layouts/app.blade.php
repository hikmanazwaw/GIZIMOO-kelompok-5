<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Manajemen Profil Balita') | GIZIMOO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f8f1;
            color: #20342a;
        }

        .navbar-brand,
        .text-gizimoo {
            color: #214f39;
        }

        .btn-gizimoo {
            background: #214f39;
            border-color: #214f39;
            color: #fff;
        }

        .btn-gizimoo:hover {
            background: #173c2a;
            border-color: #173c2a;
            color: #fff;
        }

        .page-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 .25rem 1rem rgba(32, 52, 42, .07);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">GIZIMOO</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="{{ route('about') }}">Tentang GIZIMOO</a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a class="nav-link" href="{{ route('monitoring.index') }}">Pemantauan</a>
                            <a class="nav-link" href="{{ route('balita.index') }}">Profil Balita</a>
                            <a class="nav-link" href="{{ route('bidans.index') }}">Data Bidan</a>
                            <a class="nav-link" href="{{ route('ibu-hamils.index') }}">Ibu Hamil</a>
                            <a class="nav-link" href="{{ route('growth-records.index') }}">Catatan Gizi</a>
                            <a class="nav-link" href="{{ route('ibu-growth-records.index') }}">Gizi Ibu</a>
                            <a class="nav-link" href="{{ route('immunization-timelines.index') }}">Jadwal Imunisasi</a>
                            <a class="nav-link" href="{{ route('reminders.index') }}">Pengingat</a>
                            <a class="nav-link" href="{{ route('monitoring.immunizations') }}">Riwayat Imunisasi</a>
                            <a class="nav-link" href="{{ route('ibu-immunizations.index') }}">Imunisasi Ibu</a>
                            <a class="nav-link" href="{{ route('consultations.index') }}">Konsultasi Bidan</a>
                            <a class="nav-link" href="{{ route('users.index') }}">Akun Pengguna</a>
                            <a class="nav-link" href="{{ route('posyandus.index') }}">Data Posyandu</a>
                            <a class="nav-link" href="{{ route('consultation-categories.index') }}">Kategori Konsultasi</a>
                        @elseif (auth()->user()->isBidan())
                            <a class="nav-link" href="{{ route('consultations.index') }}">
                                Konsultasi Bidan
                                @if (auth()->user()->unreadNotifications()->count() > 0)
                                    <span class="badge rounded-pill text-bg-success">{{ auth()->user()->unreadNotifications()->count() }}</span>
                                @endif
                            </a>
                            <a class="nav-link" href="{{ route('consultation-availability.index') }}">Ketersediaan</a>
                            <a class="nav-link" href="{{ route('bidan-profile.edit') }}">Profil Bidan</a>
                        @else
                            <a class="nav-link" href="{{ route('monitoring.index') }}">Pemantauan</a>
                            <a class="nav-link" href="{{ route('balita.index') }}">Profil Balita</a>
                            <a class="nav-link" href="{{ route('bidans.index') }}">Data Bidan</a>
                            <a class="nav-link" href="{{ route('ibu-hamils.index') }}">Ibu Hamil</a>
                            <a class="nav-link" href="{{ route('growth-records.index') }}">Catatan Gizi</a>
                            <a class="nav-link" href="{{ route('ibu-growth-records.index') }}">Gizi Ibu</a>
                            <a class="nav-link" href="{{ route('immunization-timelines.index') }}">Jadwal Imunisasi</a>
                            <a class="nav-link" href="{{ route('reminders.index') }}">Pengingat</a>
                            <a class="nav-link" href="{{ route('monitoring.immunizations') }}">Riwayat Imunisasi</a>
                            <a class="nav-link" href="{{ route('ibu-immunizations.index') }}">Imunisasi Ibu</a>
                            @if (auth()->user()->isKeluarga())
                                <a class="nav-link" href="{{ route('consultations.index') }}">
                                    Konsultasi Bidan
                                    @if (auth()->user()->unreadNotifications()->count() > 0)
                                        <span class="badge rounded-pill text-bg-success">{{ auth()->user()->unreadNotifications()->count() }}</span>
                                    @endif
                                </a>
                            @endif
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center ms-lg-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-success btn-sm">Keluar</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
