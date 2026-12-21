@extends('layouts.app')

@section('title', 'Ruang Chat Konsultasi Online')

@push('scripts')
    <script>
        const chatArea = document.getElementById('chat-messages');
        if (chatArea) {
            chatArea.scrollTop = chatArea.scrollHeight;
        }
    </script>
@endpush

@section('content')
    <div class="row g-4 pb-5 pb-lg-0">
        <div class="col-lg-3 d-none d-lg-block">
            @include('consultations.online._nav', ['active' => 'messages'])
        </div>
        <div class="col-lg-9">
            <a href="{{ route('consultations.online.messages') }}" class="d-lg-none text-decoration-none mb-3 d-inline-block">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke daftar percakapan
            </a>
            <div class="card page-card overflow-hidden" style="height: calc(100vh - 12rem); min-height: 34rem;">
                <div class="row g-0 h-100">
                    <aside class="col-md-4 border-end d-none d-md-block" aria-label="Daftar percakapan">
                        <div class="p-3 border-bottom fw-semibold">Percakapan</div>
                        <div class="overflow-auto" style="height: calc(100% - 3.5rem)">
                            @foreach ($conversations as $conversation)
                                @php($lastMessage = $conversation->messages->first())
                                <a href="{{ route('consultations.online.chat', $conversation) }}" class="d-flex align-items-center gap-2 p-3 text-decoration-none text-dark border-bottom {{ $conversation->id === $consultation->id ? 'bg-primary-subtle' : '' }}">
                                    <img src="{{ $conversation->bidan->avatar_url }}" alt="Avatar {{ $conversation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="44" height="44">
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="d-flex justify-content-between gap-2">
                                            <strong class="small text-truncate">{{ $conversation->bidan->nama_bidan }}</strong>
                                            <small class="text-secondary">{{ $lastMessage?->created_at?->format('H:i') }}</small>
                                        </div>
                                        <p class="small text-secondary text-truncate mb-0">{{ $lastMessage?->body ?? 'Belum ada pesan' }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </aside>

                    <section class="col-12 col-md-8 d-flex flex-column h-100" aria-label="Ruang chat">
                        <header class="d-flex align-items-center gap-3 p-3 border-bottom bg-white">
                            <a href="{{ route('consultations.online.messages') }}" class="d-md-none text-decoration-none text-dark" aria-label="Kembali">
                                <i class="bi bi-arrow-left fs-5"></i>
                            </a>
                            <img src="{{ $consultation->bidan->avatar_url }}" alt="Avatar {{ $consultation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="48" height="48">
                            <div>
                                <h1 class="h6 mb-0">{{ $consultation->bidan->nama_bidan }}</h1>
                                <small class="text-secondary">
                                    {{ $consultation->bidan->status_aktif }}
                                    @if ($consultation->balita_name || $consultation->ibu_hamil_name)
                                        · {{ $consultation->balita_name ?? $consultation->ibu_hamil_name }}
                                    @endif
                                </small>
                                <div class="small text-secondary">{{ $consultation->topic }} · {{ $consultation->family_name }}</div>
                            </div>
                        </header>

                        <div id="chat-messages" class="flex-grow-1 overflow-auto p-3 p-md-4" style="background: #f7f9fc">
                            @forelse ($consultation->messages as $message)
                                @php($isMine = auth()->guest() ? $message->sender_user_id === null : $message->sender_user_id === auth()->id())
                                <div class="d-flex mb-3 {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}">
                                    <article class="px-3 py-2 rounded-4 text-break {{ $isMine ? 'bg-primary text-white' : 'bg-white border' }}" style="max-width: 78%; white-space: pre-wrap">
                                        <p class="mb-1">{{ $message->body }}</p>
                                        <time class="d-block text-end {{ $isMine ? 'text-white-50' : 'text-secondary' }}" style="font-size: .72rem" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d/m/Y H:i') }}</time>
                                    </article>
                                </div>
                            @empty
                                <div class="h-100 d-flex align-items-center justify-content-center text-secondary text-center">
                                    <div>
                                        <i class="bi bi-chat-square-text fs-1 d-block mb-2" aria-hidden="true"></i>
                                        Belum ada pesan dalam percakapan ini.
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        @if ($canMessage)
                            <form action="{{ route('consultations.messages.store', $consultation) }}" method="POST" class="p-3 border-top bg-white">
                                @csrf
                                <div class="input-group">
                                    <textarea id="body" name="body" class="form-control @error('body') is-invalid @enderror" rows="1" maxlength="3000" placeholder="Tulis pesan..." required aria-label="Tulis pesan"></textarea>
                                    <button class="btn btn-primary px-3" type="submit" aria-label="Kirim pesan"><i class="bi bi-send-fill" aria-hidden="true"></i></button>
                                </div>
                                @error('body') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </form>
                        @else
                            <div class="p-3 border-top text-secondary text-center small">Percakapan ini sudah ditutup.</div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
