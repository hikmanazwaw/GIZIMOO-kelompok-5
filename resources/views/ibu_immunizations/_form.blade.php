@php
    $selectedId = (string) old('ibu_hamil_id', $selectedIbuHamilId ?? $ibuImmunization?->ibu_hamil_id ?? '');
    $selectedIbuHamil = $ibuHamils->first(fn ($ibuHamil) => (string) $ibuHamil->id === $selectedId);
@endphp

<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="mb-3">
        <label for="ibu_hamil_id" class="form-label">Ibu Hamil</label>
        <select class="form-select @error('ibu_hamil_id') is-invalid @enderror" id="ibu_hamil_id" name="ibu_hamil_id" required>
            <option value="">Pilih ibu hamil</option>
            @foreach ($ibuHamils as $ibuHamil)
                <option
                    value="{{ $ibuHamil->id }}"
                    data-name="{{ $ibuHamil->nama_ibu }}"
                    data-nik="{{ $ibuHamil->nik_ibu }}"
                    data-hpht="{{ $ibuHamil->hpht->format('Y-m-d') }}"
                    data-hpl="{{ $ibuHamil->hpl->format('Y-m-d') }}"
                    @selected($selectedId === (string) $ibuHamil->id)
                >
                    {{ $ibuHamil->nama_ibu }} — {{ $ibuHamil->nik_ibu }}
                </option>
            @endforeach
        </select>
        @error('ibu_hamil_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div id="ibu-info" class="alert alert-info {{ $selectedIbuHamil ? '' : 'd-none' }}">
        <strong>Referensi kehamilan</strong>
        <div>Nama: <span data-ibu-name>{{ $selectedIbuHamil?->nama_ibu }}</span></div>
        <div>NIK: <span data-ibu-nik>{{ $selectedIbuHamil?->nik_ibu }}</span></div>
        <div>HPHT: <span data-ibu-hpht>{{ $selectedIbuHamil?->hpht?->format('d-m-Y') }}</span></div>
        <div>HPL: <span data-ibu-hpl>{{ $selectedIbuHamil?->hpl?->format('d-m-Y') }}</span></div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama_imunisasi" class="form-label">Nama Imunisasi</label>
            <input type="text" class="form-control @error('nama_imunisasi') is-invalid @enderror" id="nama_imunisasi" name="nama_imunisasi" list="mother-vaccines" value="{{ old('nama_imunisasi', $ibuImmunization?->nama_imunisasi) }}" maxlength="100" required>
            <datalist id="mother-vaccines">
                <option value="Td/Tetanus">
                <option value="Vaksin sesuai rekomendasi tenaga kesehatan">
            </datalist>
            @error('nama_imunisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="jenis_imunisasi" class="form-label">Jenis Imunisasi</label>
            <input type="text" class="form-control @error('jenis_imunisasi') is-invalid @enderror" id="jenis_imunisasi" name="jenis_imunisasi" value="{{ old('jenis_imunisasi', $ibuImmunization?->jenis_imunisasi) }}" maxlength="50" placeholder="Td, Influenza, atau COVID-19" required>
            @error('jenis_imunisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="dosis" class="form-label">Dosis <span class="text-secondary">(opsional)</span></label>
        <input type="text" class="form-control @error('dosis') is-invalid @enderror" id="dosis" name="dosis" value="{{ old('dosis', $ibuImmunization?->dosis) }}" maxlength="50" placeholder="Contoh: Td 1, Td 2">
        @error('dosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_pemberian" class="form-label">Tanggal Pemberian</label>
            <input type="date" class="form-control @error('tanggal_pemberian') is-invalid @enderror" id="tanggal_pemberian" name="tanggal_pemberian" value="{{ old('tanggal_pemberian', $ibuImmunization?->tanggal_pemberian?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}">
            @error('tanggal_pemberian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="usia_kehamilan_saat_imunisasi" class="form-label">Usia Kehamilan Saat Imunisasi <span class="text-secondary">(opsional)</span></label>
            <input type="text" class="form-control @error('usia_kehamilan_saat_imunisasi') is-invalid @enderror" id="usia_kehamilan_saat_imunisasi" name="usia_kehamilan_saat_imunisasi" value="{{ old('usia_kehamilan_saat_imunisasi', $ibuImmunization?->usia_kehamilan_saat_imunisasi) }}" maxlength="50" placeholder="Contoh: 20 minggu 0 hari">
            <small class="text-secondary">Hasil otomatis dapat diperiksa dan dikoreksi kader.</small>
            @error('usia_kehamilan_saat_imunisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_jadwal" class="form-label">Tanggal Pelaksanaan Jadwal</label>
            <input type="date" class="form-control @error('tanggal_jadwal') is-invalid @enderror" id="tanggal_jadwal" name="tanggal_jadwal" value="{{ old('tanggal_jadwal', $ibuImmunization?->tanggal_jadwal?->format('Y-m-d')) }}">
            <small class="text-secondary">Isi berdasarkan riwayat imunisasi, usia kehamilan, dan rekomendasi tenaga kesehatan.</small>
            @error('tanggal_jadwal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="pengingat_hari" class="form-label">Pengingat Sebelum Jadwal</label>
            <select class="form-select @error('pengingat_hari') is-invalid @enderror" id="pengingat_hari" name="pengingat_hari">
                <option value="">Tanpa pengingat</option>
                @foreach ([7 => '7 hari sebelum', 3 => '3 hari sebelum', 1 => '1 hari sebelum', 0 => 'Pada hari pelaksanaan'] as $days => $label)
                    <option value="{{ $days }}" @selected((string) old('pengingat_hari', $ibuImmunization?->pengingat_hari) === (string) $days)>{{ $label }}</option>
                @endforeach
            </select>
            @error('pengingat_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="alert alert-light border mb-3" role="note">
        Jadwal Td/Tetanus dan vaksinasi lain tidak ditentukan otomatis. Ikuti riwayat imunisasi serta rekomendasi tenaga kesehatan.
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="lokasi_pemberian" class="form-label">Lokasi Pemberian <span class="text-secondary">(opsional)</span></label>
            <input type="text" class="form-control @error('lokasi_pemberian') is-invalid @enderror" id="lokasi_pemberian" name="lokasi_pemberian" value="{{ old('lokasi_pemberian', $ibuImmunization?->lokasi_pemberian) }}" maxlength="100" placeholder="Contoh: Puskesmas Kecamatan">
            @error('lokasi_pemberian')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_imunisasi_berikutnya" class="form-label">Tanggal Imunisasi Berikutnya</label>
            <input type="date" class="form-control @error('tanggal_imunisasi_berikutnya') is-invalid @enderror" id="tanggal_imunisasi_berikutnya" name="tanggal_imunisasi_berikutnya" value="{{ old('tanggal_imunisasi_berikutnya', $ibuImmunization?->tanggal_imunisasi_berikutnya?->format('Y-m-d')) }}">
            @error('tanggal_imunisasi_berikutnya')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status Imunisasi</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="">Pilih status</option>
            @foreach (['Sudah Diberikan', 'Terjadwal', 'Terlambat'] as $status)
                <option value="{{ $status }}" @selected(old('status', $ibuImmunization?->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
        <label for="catatan" class="form-label">Catatan <span class="text-secondary">(opsional)</span></label>
        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $ibuImmunization?->catatan) }}</textarea>
        @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('ibu-immunizations.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

@push('scripts')
<script>
    const ibuSelect = document.getElementById('ibu_hamil_id');
    const givenDateInput = document.getElementById('tanggal_pemberian');
    const pregnancyAgeInput = document.getElementById('usia_kehamilan_saat_imunisasi');
    const ibuInfo = document.getElementById('ibu-info');

    function formatIndonesianDate(dateString) {
        if (!dateString) return '';
        return new Date(dateString + 'T00:00:00').toLocaleDateString('id-ID');
    }

    function updateIbuInfo() {
        const option = ibuSelect.options[ibuSelect.selectedIndex];
        if (!option.value) {
            ibuInfo.classList.add('d-none');
            givenDateInput.removeAttribute('min');
            return;
        }

        ibuInfo.classList.remove('d-none');
        ibuInfo.querySelector('[data-ibu-name]').textContent = option.dataset.name;
        ibuInfo.querySelector('[data-ibu-nik]').textContent = option.dataset.nik;
        ibuInfo.querySelector('[data-ibu-hpht]').textContent = formatIndonesianDate(option.dataset.hpht);
        ibuInfo.querySelector('[data-ibu-hpl]').textContent = formatIndonesianDate(option.dataset.hpl);
        calculatePregnancyAge();
    }

    function calculatePregnancyAge() {
        const option = ibuSelect.options[ibuSelect.selectedIndex];
        if (!option.value || !givenDateInput.value) return;

        if (givenDateInput.value < option.dataset.hpht) {
            pregnancyAgeInput.value = '';
            return;
        }

        const hpht = new Date(option.dataset.hpht + 'T00:00:00');
        const given = new Date(givenDateInput.value + 'T00:00:00');
        const days = Math.max(0, Math.floor((given - hpht) / 86400000));
        pregnancyAgeInput.value = Math.floor(days / 7) + ' minggu ' + (days % 7) + ' hari';
    }

    ibuSelect.addEventListener('change', updateIbuInfo);
    givenDateInput.addEventListener('change', calculatePregnancyAge);
    updateIbuInfo();
</script>
@endpush
