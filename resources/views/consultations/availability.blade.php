@extends('layouts.app')

@section('title', 'Ketersediaan Konsultasi')

@section('content')
    <div class="mb-4">
        <a href="{{ route('consultations.index') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke konsultasi
        </a>
        <h1 class="h2 mt-3 mb-1">Ketersediaan Konsultasi</h1>
        <p class="text-secondary mb-0">Tambahkan slot waktu yang benar-benar dapat dilayani. Slot yang diminta atau dipesan tidak dapat dihapus.</p>
    </div>

    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <h2 class="h5 mb-3">Tambah slot waktu</h2>
            <form action="{{ route('consultation-availability.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    @if (auth()->user()->isAdmin())
                        <div class="col-12 col-md-4">
                            <label for="bidan_id" class="form-label">Bidan</label>
                            <select id="bidan_id" name="bidan_id" class="form-select @error('bidan_id') is-invalid @enderror" required>
                                <option value="">Pilih bidan aktif</option>
                                @foreach ($bidans as $bidan)
                                    <option value="{{ $bidan->id }}" @selected(old('bidan_id') == $bidan->id)>{{ $bidan->nama_bidan }}</option>
                                @endforeach
                            </select>
                            @error('bidan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endif
                    <div class="col-12 col-md-4">
                        <label for="starts_at" class="form-label">Mulai</label>
                        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" class="form-control @error('starts_at') is-invalid @enderror" required>
                        @error('starts_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="ends_at" class="form-label">Selesai</label>
                        <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" class="form-control @error('ends_at') is-invalid @enderror" required>
                        @error('ends_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <button class="btn btn-gizimoo" type="submit">Simpan Ketersediaan</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="card page-card">
        <div class="card-header bg-white border-0 p-3 p-lg-4 pb-0">
            <h2 class="h5 mb-1">Slot waktu</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Bidan</th><th>Mulai</th><th>Selesai</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($slots as $slot)
                            <tr>
                                <td>{{ $slot->bidan->nama_bidan }}</td>
                                <td>{{ $slot->starts_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $slot->ends_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ $slot->status === 'available' ? 'text-bg-success' : ($slot->status === 'requested' ? 'text-bg-primary' : 'text-bg-secondary') }}">
                                        {{ ['available' => 'Tersedia', 'requested' => 'Menunggu konfirmasi', 'booked' => 'Dipesan'][$slot->status] ?? $slot->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($slot->status === \App\Models\ConsultationAvailabilitySlot::STATUS_AVAILABLE)
                                        <form action="{{ route('consultation-availability.destroy', $slot) }}" method="POST" onsubmit="return confirm('Hapus slot yang belum dipesan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">Tidak dapat dihapus</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada slot waktu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($slots->hasPages())
            <div class="card-footer bg-white border-0">{{ $slots->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
@endsection
