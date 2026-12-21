@extends('layouts.app')

@section('title', 'Daftar Bidan Online')

@section('content')
    <div class="row g-4 pb-5 pb-lg-0">
        <div class="col-lg-3">@include('consultations.online._nav', ['active' => 'midwives'])</div>
        <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <p class="text-primary fw-bold small mb-2">DAFTAR BIDAN CHAT</p>
                    <h1 class="h2 mb-1">Daftar Bidan</h1>
                    <p class="text-secondary mb-0">Pilih bidan dan profil konsultasi sebelum memulai percakapan.</p>
                </div>
                <form action="{{ route('consultations.online.midwives') }}" method="GET" class="d-flex gap-2">
                    <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari bidan">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </form>
            </div>

            <div class="row g-3">
                @forelse ($bidans as $bidan)
                    <div class="col-12 col-md-6">
                        <article class="card page-card h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <img src="{{ $bidan->avatar_url }}" alt="Avatar {{ $bidan->nama_bidan }}" class="rounded-circle object-fit-cover border" width="72" height="72">
                                    <div>
                                        <h2 class="h5 mb-1">{{ $bidan->nama_bidan }}</h2>
                                        <p class="small text-secondary mb-2">{{ $bidan->tempat_praktik ?: 'Informasi praktik belum tersedia' }}</p>
                                        <span class="badge {{ $bidan->status_badge_class }}">{{ $bidan->status_aktif }}</span>
                                    </div>
                                </div>
                                <p class="text-secondary small mb-3">{{ $bidan->catatan ?: 'Siap membantu konsultasi kesehatan ibu dan anak.' }}</p>
                                @if ($bidan->status_aktif === 'Aktif' && $bidan->user_id)
                                    <form action="{{ route('consultations.online.start') }}" method="POST" class="border-top pt-3">
                                        @csrf
                                        <input type="hidden" name="bidan_id" value="{{ $bidan->id }}">
                                        <label for="profile-{{ $bidan->id }}" class="form-label small">Profil konsultasi (opsional)</label>
                                        <select id="profile-{{ $bidan->id }}" class="form-select form-select-sm mb-3" name="profile" onchange="this.form.querySelector('[name=balita_id]').value=''; this.form.querySelector('[name=ibu_hamil_id]').value=''; const [type,id]=this.value.split(':'); if(type==='balita') this.form.querySelector('[name=balita_id]').value=id; if(type==='ibu') this.form.querySelector('[name=ibu_hamil_id]').value=id;">
                                            <option value="">Konsultasi umum</option>
                                            @foreach ($balitas as $balita)
                                                <option value="balita:{{ $balita->id }}" @selected(request('balita_id') == $balita->id)>Balita — {{ $balita->nama_anak }}</option>
                                            @endforeach
                                            @foreach ($ibuHamils as $ibuHamil)
                                                <option value="ibu:{{ $ibuHamil->id }}" @selected(request('ibu_hamil_id') == $ibuHamil->id)>Ibu hamil — {{ $ibuHamil->nama_ibu }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="balita_id" value="{{ request('balita_id') }}">
                                        <input type="hidden" name="ibu_hamil_id" value="{{ request('ibu_hamil_id') }}">
                                        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-chat-dots me-1" aria-hidden="true"></i>Mulai Chat</button>
                                    </form>
                                @else
                                    <button class="btn btn-outline-secondary w-100" type="button" disabled>Bidan belum tersedia untuk chat</button>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-light border">Tidak ada bidan yang cocok dengan pencarian.</div></div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
