@extends('layouts.app')

@section('title', 'Detail Konsultasi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('consultations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke riwayat
        </a>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mt-3">
            <div>
                <p class="text-uppercase small fw-bold text-success mb-2">{{ $consultation->category->name }}</p>
                <h1 class="h2 mb-1">{{ $consultation->topic }}</h1>
                <p class="text-secondary mb-0">
                    {{ $consultation->family_name }} · {{ $consultation->bidan->nama_bidan }}
                    · {{ $consultation->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <span class="badge fs-6 {{ $consultation->status_badge_class }}">{{ $consultation->status_label }}</span>
        </div>
    </div>

    <div class="alert alert-warning border-0 rounded-4" role="alert">
        Konsultasi digital tidak menggantikan pemeriksaan langsung. Untuk kondisi darurat, segera hubungi fasilitas kesehatan atau IGD setempat; jangan menunggu balasan melalui aplikasi.
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <section class="card page-card mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Informasi konsultasi</h2>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img
                            src="{{ $consultation->bidan->avatar_url }}"
                            alt="Avatar bidan {{ $consultation->bidan->nama_bidan }}"
                            class="rounded-circle object-fit-cover border"
                            width="64"
                            height="64"
                            onerror="this.onerror=null;this.src='{{ asset('images/bidan-default.svg') }}';"
                        >
                        <div>
                            <div class="fw-semibold">{{ $consultation->bidan->nama_bidan }}</div>
                            <div class="small text-secondary">{{ $consultation->bidan->tempat_praktik }}</div>
                        </div>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-5 py-2">Subjek</dt>
                        <dd class="col-7 py-2">{{ $consultation->balita_name ?? $consultation->ibu_hamil_name ?? 'Konsultasi umum' }}</dd>
                        <dt class="col-5 py-2">Metode</dt>
                        <dd class="col-7 py-2">{{ ['pesan' => 'Pesan GIZIMOO', 'telepon' => 'Telepon', 'tatap_muka' => 'Tatap muka'][$consultation->method] ?? '—' }}</dd>
                        <dt class="col-5 py-2">Tempat praktik</dt>
                        <dd class="col-7 py-2">{{ $consultation->bidan->tempat_praktik }}</dd>
                        <dt class="col-5 py-2">Jadwal praktik</dt>
                        <dd class="col-7 py-2">{{ $consultation->bidan->jadwal_praktik ?: 'Belum dicantumkan' }}</dd>
                    </dl>
                    <h3 class="h6 mt-3">Pertanyaan atau keluhan</h3>
                    <p class="mb-0 text-break">{{ $consultation->description }}</p>
                </div>
            </section>

            @if ($canRespond)
                <section class="card page-card">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3">Kelola status konsultasi</h2>
                        <form action="{{ route('consultations.respond', $consultation) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <label for="response_note" class="form-label">Catatan tanggapan (opsional)</label>
                            <textarea id="response_note" name="response_note" rows="2" maxlength="1000" class="form-control mb-3">{{ old('response_note') }}</textarea>
                            @error('action') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                            <div class="d-flex flex-wrap gap-2">
                                @if ($consultation->status === \App\Models\Consultation::STATUS_PENDING)
                                    <button class="btn btn-success" name="action" value="accept">Terima</button>
                                @endif
                                @if (in_array($consultation->status, [\App\Models\Consultation::STATUS_PENDING, \App\Models\Consultation::STATUS_ACCEPTED], true))
                                    <button class="btn btn-outline-danger" name="action" value="decline" onclick="return confirm('Tolak konsultasi ini?')">Tolak</button>
                                @endif
                                @if (in_array($consultation->status, [\App\Models\Consultation::STATUS_ACCEPTED, \App\Models\Consultation::STATUS_SCHEDULED], true))
                                    <button class="btn btn-outline-success" name="action" value="complete">Tandai selesai</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </section>
            @endif
        </div>

        <div class="col-12 col-xl-8">
            <section class="card page-card mb-4" id="messages">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h2 class="h5 mb-1">Pesan konsultasi</h2>
                    <p class="small text-secondary mb-0">Pesan disimpan dalam aplikasi. Halaman ini tidak menyediakan komunikasi real-time.</p>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3 mb-4">
                        @forelse ($consultation->messages as $message)
                            <article class="border rounded-4 p-3 {{ $message->sender_user_id === auth()->id() ? 'align-self-end bg-success-subtle' : 'align-self-start bg-light' }}" style="max-width: min(100%, 42rem)">
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <span class="fw-semibold">{{ $message->sender_name }}</span>
                                    <time class="small text-secondary" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d/m/Y H:i') }}</time>
                                </div>
                                <p class="mb-0 text-break" style="white-space: pre-wrap">{{ $message->body }}</p>
                            </article>
                        @empty
                            <p class="text-secondary text-center py-4 mb-0">Belum ada pesan. Balasan bidan akan tersimpan di percakapan ini.</p>
                        @endforelse
                    </div>

                    @if ($canMessage)
                        <form action="{{ route('consultations.messages.store', $consultation) }}" method="POST">
                            @csrf
                            <label for="body" class="form-label">Tulis pesan</label>
                            <textarea id="body" name="body" rows="3" maxlength="3000" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>
                            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-gizimoo" data-submit-once><i class="bi bi-send me-1" aria-hidden="true"></i> Kirim pesan</button>
                            </div>
                        </form>
                    @else
                        <p class="text-secondary small mb-0">Percakapan sudah ditutup dan tidak menerima pesan baru.</p>
                    @endif
                </div>
            </section>

            <section class="card page-card">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">Jadwal konsultasi</h2>
                            <p class="text-secondary small mb-0">Hanya slot yang dibuat bidan dan belum dipesan yang dapat dipilih.</p>
                        </div>
                    </div>

                    @if ($canRequestSchedule)
                        <form action="{{ route('consultations.schedules.store', $consultation) }}" method="POST" class="border rounded-4 p-3 mb-4">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-md-6">
                                    <label for="availability_slot_id" class="form-label">Pilih waktu tersedia</label>
                                    <select id="availability_slot_id" name="availability_slot_id" class="form-select @error('availability_slot_id') is-invalid @enderror" required>
                                        <option value="">Pilih slot</option>
                                        @foreach ($availableSlots as $slot)
                                            <option value="{{ $slot->id }}" @selected(old('availability_slot_id') == $slot->id)>
                                                {{ $slot->starts_at->format('d/m/Y H:i') }}–{{ $slot->ends_at->format('H:i') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('availability_slot_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if ($availableSlots->isEmpty())
                                        <div class="form-text">Belum ada waktu tersedia untuk bidan ini.</div>
                                    @endif
                                </div>
                                <div class="col-12 col-md-4">
                                    <label for="method" class="form-label">Metode</label>
                                    <select id="method" name="method" class="form-select" required>
                                        <option value="telepon">Telepon</option>
                                        <option value="tatap_muka">Tatap muka</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2">
                                    <button class="btn btn-gizimoo w-100" type="submit" @disabled($availableSlots->isEmpty())>Ajukan</button>
                                </div>
                            </div>
                        </form>
                    @endif

                    @if ($canRespond && $currentSchedule?->status === \App\Models\ConsultationSchedule::STATUS_PENDING)
                        <form action="{{ route('consultation-schedules.respond', $currentSchedule) }}" method="POST" class="border rounded-4 p-3 mb-4">
                            @csrf
                            @method('PATCH')
                            <label for="response_note" class="form-label">Catatan jadwal (opsional)</label>
                            <input id="response_note" name="response_note" maxlength="1000" class="form-control mb-3" value="{{ old('response_note') }}">
                            <div class="row g-2 align-items-end">
                                <div class="col-12 col-md-6">
                                    <label for="replacement_slot" class="form-label">Slot pengganti (jika menjadwalkan ulang)</label>
                                    <select id="replacement_slot" name="availability_slot_id" class="form-select">
                                        <option value="">Pilih slot pengganti</option>
                                        @foreach ($availableSlots as $slot)
                                            <option value="{{ $slot->id }}">{{ $slot->starts_at->format('d/m/Y H:i') }}–{{ $slot->ends_at->format('H:i') }}</option>
                                        @endforeach
                                    </select>
                                    @error('availability_slot_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12 col-md-6 d-flex flex-wrap gap-2">
                                    <button class="btn btn-success" name="action" value="confirm">Konfirmasi</button>
                                    <button class="btn btn-outline-primary" name="action" value="reschedule">Jadwalkan ulang</button>
                                    <button class="btn btn-outline-danger" name="action" value="decline" onclick="return confirm('Tolak permintaan jadwal ini?')">Tolak waktu</button>
                                </div>
                            </div>
                        </form>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr><th>Tanggal dan waktu</th><th>Metode</th><th>Status</th><th>Catatan</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($consultation->schedules as $schedule)
                                    <tr>
                                        <td>{{ $schedule->starts_at->format('d/m/Y H:i') }}–{{ $schedule->ends_at->format('H:i') }}</td>
                                        <td>{{ $schedule->method === 'telepon' ? 'Telepon' : 'Tatap muka' }}</td>
                                        <td>
                                            <span class="badge {{ $schedule->status === 'confirmed' ? 'text-bg-success' : ($schedule->status === 'pending' ? 'text-bg-primary' : 'text-bg-secondary') }}">
                                                {{ ['pending' => 'Menunggu konfirmasi', 'confirmed' => 'Dikonfirmasi', 'declined' => 'Ditolak', 'rescheduled' => 'Dijadwalkan ulang'][$schedule->status] ?? $schedule->status }}
                                            </span>
                                        </td>
                                        <td>{{ $schedule->response_note ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-secondary text-center py-4">Belum ada permintaan jadwal.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('button[data-submit-once]').forEach((button) => {
            button.closest('form')?.addEventListener('submit', () => {
                button.disabled = true;
                button.textContent = 'Mengirim...';
            });
        });
    </script>
@endpush
