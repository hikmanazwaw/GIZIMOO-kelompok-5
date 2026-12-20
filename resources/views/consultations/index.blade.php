@extends('layouts.app')

@section('title', 'Konsultasi Bidan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-success mb-2">Layanan GIZIMOO</p>
            <h1 class="h2 mb-1">Konsultasi Bidan</h1>
            <p class="text-secondary mb-0">Dapatkan informasi dan konsultasikan kondisi kesehatan ibu dan anak bersama bidan melalui layanan GIZIMOO.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @guest
                <a href="{{ route('consultations.create') }}" class="btn btn-gizimoo">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Ajukan Konsultasi
                </a>
            @else
            @if (auth()->user()->isKeluarga())
                <a href="{{ route('consultations.create') }}" class="btn btn-gizimoo">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Ajukan Konsultasi
                </a>
            @endif
            @if (auth()->user()->isBidan())
                <a href="{{ route('consultation-availability.index') }}" class="btn btn-gizimoo">
                    <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i> Atur Ketersediaan
                </a>
            @endif
            @if (auth()->user()->isAdmin())
                <a href="{{ route('consultation-categories.index') }}" class="btn btn-outline-success">
                    <i class="bi bi-sliders me-1" aria-hidden="true"></i> Kelola Kategori
                </a>
            @endif
            @endguest
        </div>
    </div>

    <div class="alert alert-warning border-0 rounded-4" role="alert">
        <strong><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Perhatian:</strong>
        konsultasi digital tidak menggantikan pemeriksaan langsung. Untuk kondisi darurat, segera hubungi fasilitas kesehatan atau IGD setempat; jangan menunggu balasan melalui aplikasi.
    </div>

    @if ($notifications->isNotEmpty())
        <section class="alert alert-info border-0 rounded-4 mb-4" aria-labelledby="consultation-notifications-heading">
            <h2 class="h5" id="consultation-notifications-heading">Notifikasi belum dibaca</h2>
            <ul class="mb-0">
                @foreach ($notifications as $notification)
                    <li>
                        {{ $notification->data['title'] ?? 'Pembaruan konsultasi' }}
                        @if (isset($notification->data['consultation_id']))
                            <a href="{{ route('consultations.show', $notification->data['consultation_id']) }}" class="alert-link ms-1">Buka percakapan</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mb-4" aria-label="Ringkasan konsultasi">
        <div class="row g-3">
            @foreach ([
                ['label' => 'Total konsultasi', 'value' => $statistics['total'], 'icon' => 'bi-chat-square-text'],
                ['label' => 'Menunggu respons', 'value' => $statistics['pending'], 'icon' => 'bi-hourglass-split'],
                ['label' => 'Terjadwal', 'value' => $statistics['scheduled'], 'icon' => 'bi-calendar-check'],
                ['label' => 'Selesai', 'value' => $statistics['completed'], 'icon' => 'bi-check-circle'],
            ] as $statistic)
                <div class="col-6 col-xl-3">
                    <div class="card page-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3 p-lg-4">
                            <span class="rounded-4 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center fs-4 flex-shrink-0" style="width: 3.25rem; height: 3.25rem">
                                <i class="bi {{ $statistic['icon'] }}" aria-hidden="true"></i>
                            </span>
                            <span>
                                <span class="d-block text-secondary small">{{ $statistic['label'] }}</span>
                                <span class="d-block fs-3 fw-bold text-gizimoo">{{ number_format($statistic['value'], 0, ',', '.') }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    @if (auth()->guest() || auth()->user()->isKeluarga())
        <section class="mb-5" aria-labelledby="midwives-heading">
            <div class="mb-3">
                <h2 class="h4 mb-1" id="midwives-heading">Bidan yang dapat dihubungi</h2>
                <p class="text-secondary mb-0">Jam praktik adalah informasi layanan; slot janji temu hanya ditampilkan jika bidan telah mengaturnya.</p>
            </div>
            <div class="row g-3">
                @forelse ($bidans as $bidan)
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card page-card h-100">
                            <div class="card-body d-flex gap-3 p-4">
                                <img
                                    src="{{ $bidan->avatar_url }}"
                                    alt="Avatar {{ $bidan->nama_bidan }}"
                                    class="rounded-circle object-fit-cover border"
                                    width="64"
                                    height="64"
                                    onerror="this.onerror=null;this.src='{{ asset('images/bidan-default.svg') }}';"
                                >
                                <div class="min-w-0">
                                    <h3 class="h5 mb-1">{{ $bidan->nama_bidan }}</h3>
                                    <p class="text-secondary small mb-1">{{ $bidan->tempat_praktik }}</p>
                                    <p class="text-secondary small mb-2">{{ $bidan->jadwal_praktik ?: 'Jadwal praktik belum dicantumkan.' }}</p>
                                    <span class="badge text-bg-success">Aktif</span>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border mb-0">Belum ada bidan aktif yang memiliki akun konsultasi tertaut. Silakan hubungi administrator.</div>
                    </div>
                @endforelse
            </div>
        </section>
    @endif

    <section aria-labelledby="consultation-history-heading">
        @php
            $isStaff = auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isBidan());
        @endphp
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1" id="consultation-history-heading">
                    {{ auth()->check() && auth()->user()->isBidan() ? 'Permintaan dan riwayat konsultasi' : (auth()->guest() ? 'Percakapan Anda' : 'Riwayat konsultasi') }}
                </h2>
                <p class="text-secondary mb-0">Pesan tersimpan di GIZIMOO dan hanya dapat dibuka oleh pemilik sesi atau bidan terkait.</p>
            </div>
        </div>

        <section class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                @if ($isStaff)
                                    <th scope="col">Keluarga</th>
                                @endif
                                <th scope="col">Topik</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Bidan</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($consultations as $consultation)
                                <tr>
                                    @if ($isStaff)
                                        <td>{{ $consultation->family_name }}</td>
                                    @endif
                                    <td>
                                        <span class="fw-semibold">{{ $consultation->topic }}</span>
                                        @if ($consultation->balita_name || $consultation->ibu_hamil_name)
                                            <span class="d-block small text-secondary">{{ $consultation->balita_name ?? $consultation->ibu_hamil_name }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $consultation->category->name }}</td>
                                    <td>{{ $consultation->bidan->nama_bidan }}</td>
                                    <td>{{ $consultation->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge {{ $consultation->status_badge_class }}">{{ $consultation->status_label }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-sm btn-outline-success">Buka</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isStaff ? 7 : 6 }}" class="text-center text-secondary py-5">
                                        Belum ada konsultasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($consultations->hasPages())
                <div class="card-footer bg-white border-0">{{ $consultations->links('pagination::bootstrap-5') }}</div>
            @endif
        </section>
    </section>
@endsection
