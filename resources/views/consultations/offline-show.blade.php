@extends('layouts.app')

@section('title', 'Detail Konsultasi Offline')

@section('content')
    <a href="{{ route('consultations.offline') }}" class="text-decoration-none text-success">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Konsultasi Offline
    </a>

    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <section class="card page-card">
                <div class="card-body p-4">
                    <p class="text-success fw-bold small mb-2">PENGAJUAN KONSULTASI OFFLINE</p>
                    <h1 class="h3 mb-2">{{ $consultation->topic }}</h1>
                    <p class="text-secondary mb-4">{{ $consultation->family_name }} · {{ $consultation->created_at->format('d/m/Y H:i') }}</p>

                    <div class="d-flex align-items-center gap-3 p-3 rounded-4 bg-success-subtle mb-4">
                        <img src="{{ $consultation->bidan->avatar_url }}" alt="Avatar {{ $consultation->bidan->nama_bidan }}" class="rounded-circle object-fit-cover" width="64" height="64">
                        <div>
                            <h2 class="h6 mb-1">{{ $consultation->bidan->nama_bidan }}</h2>
                            <p class="small text-secondary mb-0"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $consultation->bidan->tempat_praktik ?: 'Lokasi belum tersedia' }}</p>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">{{ $consultation->method === 'telepon' ? 'Telepon terjadwal' : 'Tatap muka' }}</dd>
                        <dt class="col-sm-4">Jadwal praktik</dt><dd class="col-sm-8">{{ $consultation->bidan->jadwal_praktik ?: 'Belum dicantumkan' }}</dd>
                        <dt class="col-sm-4">Profil</dt><dd class="col-sm-8">{{ $consultation->balita_name ?? $consultation->ibu_hamil_name ?? 'Konsultasi umum' }}</dd>
                        <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge {{ $consultation->status_badge_class }}">{{ $consultation->status_label }}</span></dd>
                    </dl>
                    <hr>
                    <h2 class="h6">Pertanyaan atau keluhan</h2>
                    <p class="mb-0 text-break">{{ $consultation->description }}</p>
                </div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="card page-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Status Jadwal</h2>
                    @if ($canRequestSchedule)
                        <form action="{{ route('consultations.schedules.store', $consultation) }}" method="POST" class="mb-4">
                            @csrf
                            <label for="availability_slot_id" class="form-label">Pilih waktu tersedia</label>
                            <select id="availability_slot_id" name="availability_slot_id" class="form-select mb-2" required>
                                <option value="">Pilih waktu</option>
                                @foreach ($availableSlots as $slot)
                                    <option value="{{ $slot->id }}">{{ $slot->starts_at->format('d/m/Y H:i') }}–{{ $slot->ends_at->format('H:i') }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="method" value="{{ $consultation->method }}">
                            <button class="btn btn-gizimoo w-100" type="submit" @disabled($availableSlots->isEmpty())>Ajukan Jadwal</button>
                        </form>
                    @endif
                    <div class="list-group list-group-flush">
                        @forelse ($consultation->schedules as $schedule)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $schedule->starts_at->format('d/m/Y H:i') }}–{{ $schedule->ends_at->format('H:i') }}</strong>
                                    <span class="badge text-bg-secondary">{{ $schedule->status }}</span>
                                </div>
                                <small class="text-secondary">{{ $schedule->response_note ?: 'Belum ada catatan bidan.' }}</small>
                            </div>
                        @empty
                            <div class="text-secondary text-center py-4">Belum ada jadwal yang diajukan.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
