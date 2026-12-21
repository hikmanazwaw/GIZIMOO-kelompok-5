@extends('layouts.app')

@section('title', 'Riwayat Chat Online')

@section('content')
    <div class="row g-4 pb-5 pb-lg-0">
        <div class="col-lg-3">@include('consultations.online._nav', ['active' => 'history'])</div>
        <div class="col-lg-9">
            <h1 class="h2 mb-1">Riwayat Chat</h1>
            <p class="text-secondary mb-4">Riwayat percakapan online milik pengunjung ini.</p>
            <form action="{{ route('consultations.online.history') }}" method="GET" class="card page-card mb-4">
                <div class="card-body row g-2">
                    <div class="col-md-6"><input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama bidan"></div>
                    <div class="col-md-4"><input type="date" name="date" value="{{ $date }}" class="form-control"></div>
                    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary" type="submit">Filter</button></div>
                </div>
            </form>
            <div class="row g-3">
                @forelse ($conversations as $conversation)
                    @php($lastMessage = $conversation->messages->first())
                    <div class="col-12">
                        <article class="card page-card">
                            <div class="card-body d-flex flex-column flex-md-row align-items-md-center gap-3 p-3 p-md-4">
                                <img src="{{ $conversation->bidan->avatar_url }}" alt="Avatar {{ $conversation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="56" height="56">
                                <div class="flex-grow-1">
                                    <h2 class="h6 mb-1">{{ $conversation->bidan->nama_bidan }}</h2>
                                    <p class="small text-secondary mb-1">{{ $conversation->balita_name ?? $conversation->ibu_hamil_name ?? 'Konsultasi umum' }}</p>
                                    <p class="small text-secondary mb-0">{{ $conversation->created_at->format('d/m/Y') }} · Pesan terakhir {{ $lastMessage?->created_at?->format('d/m/Y H:i') ?? '-' }}</p>
                                    <p class="small mb-0 text-truncate">{{ $lastMessage?->body ?? 'Belum ada pesan' }}</p>
                                </div>
                                <a href="{{ route('consultations.online.chat', $conversation) }}" class="btn btn-outline-primary">Buka Percakapan</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-light border text-center">Belum ada riwayat chat.</div></div>
                @endforelse
            </div>
            @if ($conversations->hasPages())
                <div class="mt-3">{{ $conversations->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
@endsection
