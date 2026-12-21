@extends('layouts.app')

@section('title', 'Pesan Konsultasi Online')

@section('content')
    <div class="row g-4 pb-5 pb-lg-0">
        <div class="col-lg-3">@include('consultations.online._nav', ['active' => 'messages'])</div>
        <div class="col-lg-9">
            <h1 class="h2 mb-1">Pesan</h1>
            <p class="text-secondary mb-4">Daftar percakapan pengunjung yang tersimpan.</p>
            <div class="card page-card">
                <div class="list-group list-group-flush">
                    @forelse ($conversations as $conversation)
                        @php($lastMessage = $conversation->messages->first())
                        <a href="{{ route('consultations.online.chat', $conversation) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3">
                            <img src="{{ $conversation->bidan->avatar_url }}" alt="Avatar {{ $conversation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="56" height="56">
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between gap-2">
                                    <strong>{{ $conversation->bidan->nama_bidan }}</strong>
                                    <small class="text-secondary">{{ $lastMessage?->created_at?->format('d/m/Y H:i') }}</small>
                                </div>
                                <p class="small text-secondary text-truncate mb-0">{{ $lastMessage?->body ?? 'Belum ada pesan' }}</p>
                            </div>
                            <i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i>
                        </a>
                    @empty
                        <div class="p-5 text-center text-secondary">Belum ada percakapan. Pilih bidan untuk memulai chat.</div>
                    @endforelse
                </div>
                @if ($conversations->hasPages())
                    <div class="card-footer bg-white border-0">{{ $conversations->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
