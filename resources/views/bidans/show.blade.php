@extends('layouts.app')

@section('title', 'Detail Bidan')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <a href="{{ route('bidans.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
            </a>
            <h1 class="h2 mt-3 mb-1">Detail Bidan</h1>
            <p class="text-secondary mb-0">Profil dan informasi praktik {{ $bidan->nama_bidan }}.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('update', $bidan)
                <a href="{{ route('bidans.edit', $bidan) }}" class="btn btn-gizimoo">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endcan
            @can('delete', $bidan)
                <form action="{{ route('bidans.destroy', $bidan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data bidan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <section class="card page-card">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Profil Bidan</h2>
                    <div class="d-flex align-items-center gap-3">
                        <img
                            src="{{ $bidan->avatar_url }}"
                            alt="Ilustrasi avatar bidan {{ $bidan->nama_bidan }}"
                            class="rounded-circle object-fit-cover border border-light shadow-sm"
                            width="96"
                            height="96"
                            onerror="this.onerror=null;this.src='{{ asset('images/bidan-default.svg') }}';"
                        >
                        <div>
                            <h3 class="h4 mb-2">{{ $bidan->nama_bidan }}</h3>
                            <span class="badge {{ $bidan->status_badge_class }}">{{ $bidan->status_aktif }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="card page-card h-100">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Informasi Kontak</h2>
                    <dl class="row mb-0">
                        @auth
                            <dt class="col-sm-5 py-2">Nomor STR</dt>
                            <dd class="col-sm-7 py-2">{{ $bidan->nomor_str ?: '-' }}</dd>
                            <dt class="col-sm-5 py-2">Nomor SIPB</dt>
                            <dd class="col-sm-7 py-2">{{ $bidan->nomor_sipb ?: '-' }}</dd>
                        @endauth
                        @auth
                        <dt class="col-sm-5 py-2">No. Telepon/WA</dt>
                        <dd class="col-sm-7 py-2">{{ $bidan->no_telepon }}</dd>
                        <dt class="col-sm-5 py-2">Email</dt>
                        <dd class="col-sm-7 py-2">
                            @if ($bidan->email)
                                <a href="mailto:{{ $bidan->email }}">{{ $bidan->email }}</a>
                            @else
                                -
                            @endif
                        </dd>
                        @else
                            <dt class="col-sm-5 py-2">Kontak</dt>
                            <dd class="col-sm-7 py-2">Gunakan formulir konsultasi GIZIMOO.</dd>
                        @endauth
                    </dl>
                    @if ($bidan->status_aktif === 'Aktif')
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <a href="{{ route('consultations.create', ['bidan_id' => $bidan->getKey(), 'method' => 'tatap_muka']) }}" class="btn btn-gizimoo">
                                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Konsultasi Offline
                            </a>
                            <form action="{{ route('consultations.online.start') }}" method="POST">
                                @csrf
                                <input type="hidden" name="bidan_id" value="{{ $bidan->getKey() }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Mulai Chat
                                </button>
                            </form>
                        </div>
                        @auth
                            @if ($bidan->whatsapp_link)
                                <a href="{{ $bidan->whatsapp_link }}" class="btn btn-success mt-2" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="card page-card h-100">
                <div class="card-body p-3 p-lg-4">
                    <h2 class="h5 mb-3">Informasi Praktik</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5 py-2">Tempat Praktik</dt>
                        <dd class="col-sm-7 py-2">{{ $bidan->tempat_praktik }}</dd>
                        <dt class="col-sm-5 py-2">Jadwal Praktik</dt>
                        <dd class="col-sm-7 py-2">{{ $bidan->jadwal_praktik ?: '-' }}</dd>
                        @auth
                            <dt class="col-sm-5 py-2">Alamat</dt>
                            <dd class="col-sm-7 py-2">{{ $bidan->alamat ?: '-' }}</dd>
                        @endauth
                    </dl>
                </div>
            </section>
        </div>

        @auth
            <div class="col-12">
                <section class="card page-card">
                    <div class="card-body p-3 p-lg-4">
                        <h2 class="h5 mb-3">Catatan Tambahan</h2>
                        <p class="mb-0">{{ $bidan->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
                    </div>
                </section>
            </div>
        @endauth
    </div>
@endsection
