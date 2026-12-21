@extends('layouts.app')

@section('title', 'Beranda Konsultasi Online')

@section('content')
    <div class="row g-4 pb-5 pb-lg-0">
        <div class="col-lg-3">
            @include('consultations.online._nav', ['active' => 'home'])
        </div>
        <div class="col-lg-9">
            <header class="card page-card mb-4 border-0" style="background: linear-gradient(135deg, #eaf3ff, #f7faff)">
                <div class="card-body p-4 p-lg-5">
                    <p class="text-primary fw-bold small mb-2"><i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i> RUANG CHAT GIZIMOO</p>
                    <h1 class="h2 mb-2">Konsultasi Online</h1>
                    <p class="text-secondary mb-4">Komunikasi chat pribadi dengan bidan untuk pertanyaan kesehatan ibu dan anak.</p>
                    <form action="{{ route('consultations.online.midwives') }}" method="GET" class="row g-2">
                        <div class="col-md-9">
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Cari nama atau tempat praktik bidan">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i>Cari Bidan</button>
                        </div>
                    </form>
                </div>
            </header>

            <section class="mb-4" aria-labelledby="available-midwives-heading">
                <div class="d-flex justify-content-between align-items-end mb-3">
                    <h2 class="h4 mb-0" id="available-midwives-heading">Bidan Tersedia</h2>
                    <a href="{{ route('consultations.online.midwives') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="row g-3">
                    @forelse ($bidans->take(6) as $bidan)
                        <div class="col-12 col-md-6">
                            <article class="card page-card h-100">
                                <div class="card-body d-flex align-items-center gap-3 p-3">
                                    <img src="{{ $bidan->avatar_url }}" alt="Avatar {{ $bidan->nama_bidan }}" class="rounded-circle object-fit-cover border" width="60" height="60">
                                    <div class="flex-grow-1 min-w-0">
                                        <h3 class="h6 mb-1 text-truncate">{{ $bidan->nama_bidan }}</h3>
                                        <p class="small text-secondary mb-2">{{ $bidan->tempat_praktik ?: 'Informasi praktik belum tersedia' }}</p>
                                        <span class="badge {{ $bidan->status_badge_class }}">{{ $bidan->status_aktif }}</span>
                                    </div>
                                    <form action="{{ route('consultations.online.start') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="bidan_id" value="{{ $bidan->id }}">
                                        <button class="btn btn-sm btn-primary" type="submit">Mulai Chat</button>
                                    </form>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12"><div class="alert alert-light border">Belum ada bidan yang tersedia.</div></div>
                    @endforelse
                </div>
            </section>

            <section aria-labelledby="last-messages-heading">
                <h2 class="h4 mb-3" id="last-messages-heading">Ringkasan Pesan Terakhir</h2>
                <div class="card page-card">
                    <div class="list-group list-group-flush">
                        @forelse ($conversations as $conversation)
                            @php($lastMessage = $conversation->messages->sortByDesc('created_at')->first())
                            <a href="{{ route('consultations.online.chat', $conversation) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3">
                                <img src="{{ $conversation->bidan->avatar_url }}" alt="Avatar {{ $conversation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="48" height="48">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between gap-2">
                                        <strong>{{ $conversation->bidan->nama_bidan }}</strong>
                                        <small class="text-secondary">{{ $lastMessage?->created_at?->format('d/m H:i') }}</small>
                                    </div>
                                    <p class="small text-secondary text-truncate mb-0">{{ $lastMessage?->body ?? 'Belum ada pesan' }}</p>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-secondary">Belum ada percakapan.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
