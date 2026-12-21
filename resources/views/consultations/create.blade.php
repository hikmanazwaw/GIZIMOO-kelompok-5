@extends('layouts.app')

@section('title', 'Ajukan Konsultasi Offline')

@section('content')
    <div class="mb-4">
        <a href="{{ route('consultations.offline') }}" class="text-decoration-none text-gizimoo">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Konsultasi Offline
        </a>
        <h1 class="h2 mt-3 mb-1">Ajukan Konsultasi Offline</h1>
        <p class="text-secondary mb-0">Pilih bidan, waktu, dan metode pertemuan terjadwal.</p>
    </div>

    <div class="alert alert-warning border-0 rounded-4" role="alert">
        Konsultasi digital tidak menggantikan pemeriksaan langsung. Untuk kondisi darurat, segera hubungi fasilitas kesehatan atau IGD setempat; jangan menunggu balasan melalui aplikasi.
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('consultations.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    @guest
                        <div class="col-12 col-md-6">
                            <label for="family_name" class="form-label">Nama pemesan</label>
                            <input id="family_name" name="family_name" value="{{ old('family_name') }}" class="form-control @error('family_name') is-invalid @enderror" maxlength="100" required>
                            @error('family_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="family_contact" class="form-label">Nomor telepon / WhatsApp</label>
                            <input id="family_contact" name="family_contact" type="tel" value="{{ old('family_contact') }}" class="form-control @error('family_contact') is-invalid @enderror" maxlength="30" autocomplete="tel" required>
                            @error('family_contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endguest
                    <div class="col-12 col-md-6">
                        <label for="consultation_category_id" class="form-label">Kategori konsultasi</label>
                        <select id="consultation_category_id" name="consultation_category_id" class="form-select @error('consultation_category_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('consultation_category_id', request('category')) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('consultation_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="member" class="form-label">Anggota keluarga (opsional)</label>
                        <select id="member" class="form-select">
                            <option value="">Konsultasi umum</option>
                            @foreach ($balitas as $balita)
                                <option value="balita:{{ $balita->id }}" @selected(old('balita_id', request('balita_id')) == $balita->id)>
                                    Balita — {{ $balita->nama_anak }}
                                </option>
                            @endforeach
                            @foreach ($ibuHamils as $ibuHamil)
                                <option value="ibu:{{ $ibuHamil->id }}" @selected(old('ibu_hamil_id', request('ibu_hamil_id')) == $ibuHamil->id)>
                                    Ibu hamil — {{ $ibuHamil->nama_ibu }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="balita_id" id="balita_id" value="{{ old('balita_id', request('balita_id')) }}">
                        <input type="hidden" name="ibu_hamil_id" id="ibu_hamil_id" value="{{ old('ibu_hamil_id', request('ibu_hamil_id')) }}">
                        @error('balita_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        @error('ibu_hamil_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        <div class="form-text">
                            @guest Semua nama profil yang tersimpan ditampilkan. @else Pilihan dibatasi pada profil keluarga yang tertaut ke akun Anda. @endguest
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="bidan_id" class="form-label">Bidan tujuan</label>
                        <select id="bidan_id" name="bidan_id" class="form-select @error('bidan_id') is-invalid @enderror" required>
                            <option value="">Pilih bidan</option>
                            @foreach ($bidans as $bidan)
                                <option value="{{ $bidan->id }}" @selected(old('bidan_id', request('bidan_id')) == $bidan->id)>
                                    {{ $bidan->nama_bidan }} — {{ $bidan->tempat_praktik }}
                                </option>
                            @endforeach
                        </select>
                        @error('bidan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if ($availabilitySlots->isEmpty())
                            <div class="form-text">Bidan dapat dipilih untuk konsultasi pesan. Belum ada slot janji temu yang tersedia.</div>
                        @endif
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="method" class="form-label">Metode konsultasi</label>
                        <select id="method" name="method" class="form-select @error('method') is-invalid @enderror" required>
                            <option value="telepon" @selected(old('method', request('method')) === 'telepon')>Telepon terjadwal</option>
                            <option value="tatap_muka" @selected(old('method', request('method', 'tatap_muka')) === 'tatap_muka')>Tatap muka terjadwal</option>
                        </select>
                        @error('method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Pesan dikirim dan dibaca di GIZIMOO; bukan layanan video atau pesan real-time.</div>
                    </div>
                    <div class="col-12" id="slot-field">
                        <label for="availability_slot_id" class="form-label">Waktu yang tersedia</label>
                        <select id="availability_slot_id" name="availability_slot_id" class="form-select @error('availability_slot_id') is-invalid @enderror">
                            <option value="">Pilih waktu</option>
                            @foreach ($availabilitySlots as $slot)
                                <option value="{{ $slot->id }}" data-bidan-id="{{ $slot->bidan_id }}" @selected(old('availability_slot_id') == $slot->id)>
                                    {{ $slot->bidan->nama_bidan }} — {{ $slot->starts_at->format('d/m/Y H:i') }}–{{ $slot->ends_at->format('H:i') }}
                                </option>
                            @endforeach
                        </select>
                        @error('availability_slot_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="topic" class="form-label">Judul atau topik</label>
                        <input id="topic" name="topic" value="{{ old('topic') }}" class="form-control @error('topic') is-invalid @enderror" maxlength="150" required>
                        @error('topic') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Pertanyaan atau keluhan</label>
                        <textarea id="description" name="description" rows="5" maxlength="3000" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Jangan mencantumkan kata sandi atau informasi yang tidak diperlukan.</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-gizimoo" type="submit" data-submit-once>Kirim Permintaan</button>
                    <a href="{{ route('consultations.offline') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const memberSelect = document.getElementById('member');
        const balitaInput = document.getElementById('balita_id');
        const ibuInput = document.getElementById('ibu_hamil_id');
        const methodSelect = document.getElementById('method');
        const slotField = document.getElementById('slot-field');
        const slotSelect = document.getElementById('availability_slot_id');
        const bidanSelect = document.getElementById('bidan_id');

        memberSelect.addEventListener('change', () => {
            balitaInput.value = '';
            ibuInput.value = '';

            if (memberSelect.value.startsWith('balita:')) {
                balitaInput.value = memberSelect.value.split(':')[1];
            } else if (memberSelect.value.startsWith('ibu:')) {
                ibuInput.value = memberSelect.value.split(':')[1];
            }
        });

        const updateSlots = () => {
            const scheduled = methodSelect.value !== 'pesan';
            slotField.hidden = !scheduled;
            slotSelect.required = scheduled;

            Array.from(slotSelect.options).forEach((option) => {
                if (!option.dataset.bidanId) {
                    return;
                }

                option.hidden = bidanSelect.value !== '' && option.dataset.bidanId !== bidanSelect.value;
            });

            if (slotSelect.selectedOptions.length && slotSelect.selectedOptions[0].hidden) {
                slotSelect.value = '';
            }
        };

        methodSelect.addEventListener('change', updateSlots);
        bidanSelect.addEventListener('change', updateSlots);
        updateSlots();

        document.querySelectorAll('button[data-submit-once]').forEach((button) => {
            button.closest('form')?.addEventListener('submit', () => {
                button.disabled = true;
                button.textContent = 'Mengirim...';
            });
        });
    </script>
@endpush
