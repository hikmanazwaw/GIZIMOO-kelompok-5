@php
    $selectedId = (string) old('balita_id', $selectedBalitaId ?? $immunization?->balita_id ?? '');
    $selectedBalita = $balitas->first(fn ($balita) => (string) $balita->id === $selectedId);
    $selectedScheduleValue = (string) old('immunization_schedule_id', $selectedScheduleId ?? $immunization?->immunization_schedule_id ?? '');
    $selectedSchedule = $schedules->first(fn ($schedule) => (string) $schedule->id === $selectedScheduleValue);
@endphp

<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="mb-3">
        <label for="balita_id" class="form-label">Balita</label>
        <select class="form-select @error('balita_id') is-invalid @enderror" id="balita_id" name="balita_id" required>
            <option value="">Pilih balita</option>
            @foreach ($balitas as $balita)
                <option
                    value="{{ $balita->id }}"
                    data-name="{{ $balita->nama_anak }}"
                    data-nik="{{ $balita->nik_anak }}"
                    data-gender="{{ $balita->jenis_kelamin }}"
                    data-birth="{{ $balita->tanggal_lahir->format('Y-m-d') }}"
                    @selected($selectedId === (string) $balita->id)
                >
                    {{ $balita->nama_anak }} — {{ $balita->nik_anak }}
                </option>
            @endforeach
        </select>
        @error('balita_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="immunization_schedule_id" class="form-label">Jadwal Acuan <span class="text-secondary">(opsional)</span></label>
        <select class="form-select @error('immunization_schedule_id') is-invalid @enderror" id="immunization_schedule_id" name="immunization_schedule_id">
            <option value="">Catatan tanpa jadwal acuan</option>
            @foreach ($schedules as $schedule)
                <option
                    value="{{ $schedule->id }}"
                    data-name="{{ $schedule->record_name }}"
                    data-type="{{ $schedule->record_type }}"
                    data-dose="{{ $schedule->dose }}"
                    @selected($selectedScheduleValue === (string) $schedule->id)
                >
                    {{ $schedule->record_name }} — dosis {{ $schedule->dose }} ({{ $schedule->age_value }} {{ $schedule->age_unit }}, {{ $schedule->region }})
                </option>
            @endforeach
        </select>
        <small class="text-secondary">Memilih jadwal mengaitkan riwayat ini dengan konfigurasi yang berlaku; tanggal pelaksanaan tetap perlu dikonfirmasi.</small>
        @error('immunization_schedule_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div id="balita-info" class="alert alert-info {{ $selectedBalita ? '' : 'd-none' }}">
        <strong>Identitas balita</strong>
        <div>Nama: <span data-balita-name>{{ $selectedBalita?->nama_anak }}</span></div>
        <div>NIK: <span data-balita-nik>{{ $selectedBalita?->nik_anak }}</span></div>
        <div>Jenis kelamin: <span data-balita-gender>{{ $selectedBalita?->jenis_kelamin }}</span></div>
        <div>Tanggal lahir: <span data-balita-birth>{{ $selectedBalita?->tanggal_lahir?->format('d-m-Y') }}</span></div>
        <div>Usia saat pemberian: <span data-balita-age>—</span></div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama_imunisasi" class="form-label">Nama Imunisasi</label>
            <input type="text" class="form-control @error('nama_imunisasi') is-invalid @enderror" id="nama_imunisasi" name="nama_imunisasi" list="child-vaccines" value="{{ old('nama_imunisasi', $selectedSchedule?->record_name ?? $immunization?->nama_imunisasi) }}" maxlength="100" required>
            <datalist id="child-vaccines">
                @foreach (['Hepatitis B (HB0)', 'BCG', 'Polio', 'DPT-HB-Hib', 'PCV', 'Rotavirus', 'IPV', 'MR'] as $vaccine)
                    <option value="{{ $vaccine }}">
                @endforeach
            </datalist>
            @error('nama_imunisasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="jenis_imunisasi" class="form-label">Jenis Imunisasi</label>
            <input type="text" class="form-control @error('jenis_imunisasi') is-invalid @enderror" id="jenis_imunisasi" name="jenis_imunisasi" value="{{ old('jenis_imunisasi', $selectedSchedule?->record_type ?? $immunization?->jenis_imunisasi) }}" maxlength="50" placeholder="Dasar, Lanjutan, atau Tambahan" required>
            @error('jenis_imunisasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="dosis" class="form-label">Dosis <span class="text-secondary">(opsional)</span></label>
        <input type="text" class="form-control @error('dosis') is-invalid @enderror" id="dosis" name="dosis" value="{{ old('dosis', $selectedSchedule?->dose ?? $immunization?->dosis) }}" maxlength="50" placeholder="Contoh: Dosis 1, Booster">
        @error('dosis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_pemberian" class="form-label">Tanggal Pemberian</label>
            <input type="date" class="form-control @error('tanggal_pemberian') is-invalid @enderror" id="tanggal_pemberian" name="tanggal_pemberian" value="{{ old('tanggal_pemberian', $immunization?->tanggal_pemberian?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}">
            @error('tanggal_pemberian')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="usia_pemberian" class="form-label">Usia Pemberian <span class="text-secondary">(opsional)</span></label>
            <input type="text" class="form-control @error('usia_pemberian') is-invalid @enderror" id="usia_pemberian" name="usia_pemberian" value="{{ old('usia_pemberian', $immunization?->usia_pemberian) }}" maxlength="50" placeholder="Contoh: 2 bulan">
            @error('usia_pemberian')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="lokasi_pemberian" class="form-label">Lokasi Pemberian <span class="text-secondary">(opsional)</span></label>
            <input type="text" class="form-control @error('lokasi_pemberian') is-invalid @enderror" id="lokasi_pemberian" name="lokasi_pemberian" value="{{ old('lokasi_pemberian', $immunization?->lokasi_pemberian) }}" maxlength="100" placeholder="Contoh: Puskesmas">
            @error('lokasi_pemberian')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_imunisasi_berikutnya" class="form-label">Tanggal Imunisasi Berikutnya</label>
            <input type="date" class="form-control @error('tanggal_imunisasi_berikutnya') is-invalid @enderror" id="tanggal_imunisasi_berikutnya" name="tanggal_imunisasi_berikutnya" value="{{ old('tanggal_imunisasi_berikutnya', $immunization?->tanggal_imunisasi_berikutnya?->format('Y-m-d')) }}">
            @error('tanggal_imunisasi_berikutnya')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_jadwal" class="form-label">Tanggal Pelaksanaan Jadwal</label>
            <input type="date" class="form-control @error('tanggal_jadwal') is-invalid @enderror" id="tanggal_jadwal" name="tanggal_jadwal" value="{{ old('tanggal_jadwal', $immunization?->tanggal_jadwal?->format('Y-m-d') ?? $suggestedScheduleDate?->format('Y-m-d')) }}">
            <small class="text-secondary">Gunakan jadwal imunisasi nasional dan riwayat pemberian anak.</small>
            @error('tanggal_jadwal')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="pengingat_hari" class="form-label">Pengingat Sebelum Jadwal</label>
            <select class="form-select @error('pengingat_hari') is-invalid @enderror" id="pengingat_hari" name="pengingat_hari">
                <option value="">Tanpa pengingat</option>
                @foreach ([7 => '7 hari sebelum', 3 => '3 hari sebelum', 1 => '1 hari sebelum', 0 => 'Pada hari pelaksanaan'] as $days => $label)
                    <option value="{{ $days }}" @selected((string) old('pengingat_hari', $immunization?->pengingat_hari) === (string) $days)>{{ $label }}</option>
                @endforeach
            </select>
            @error('pengingat_hari')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status Imunisasi</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="">Pilih status</option>
            @foreach (['Sudah Diberikan', 'Terjadwal', 'Terlambat'] as $status)
                <option value="{{ $status }}" @selected(old('status', $immunization?->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="catatan" class="form-label">Catatan <span class="text-secondary">(opsional)</span></label>
        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $immunization?->catatan) }}</textarea>
        @error('catatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('immunizations.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

<script>
    const scheduleSelect = document.getElementById('immunization_schedule_id');
    const vaccineNameInput = document.getElementById('nama_imunisasi');
    const vaccineTypeInput = document.getElementById('jenis_imunisasi');
    const vaccineDoseInput = document.getElementById('dosis');

    function updateScheduleDetails() {
        const selectedOption = scheduleSelect.options[scheduleSelect.selectedIndex];
        if (!selectedOption.value) {
            return;
        }

        vaccineNameInput.value = selectedOption.dataset.name;
        vaccineTypeInput.value = selectedOption.dataset.type;
        vaccineDoseInput.value = selectedOption.dataset.dose;
    }

    const balitaSelect = document.getElementById('balita_id');
    const givenDateInput = document.getElementById('tanggal_pemberian');
    const balitaInfo = document.getElementById('balita-info');
    const ageAtImmunization = balitaInfo.querySelector('[data-balita-age]');

    function updateBalitaInfo() {
        const selectedOption = balitaSelect.options[balitaSelect.selectedIndex];
        if (!selectedOption.value) {
            balitaInfo.classList.add('d-none');
            givenDateInput.removeAttribute('min');
            ageAtImmunization.textContent = '—';
            return;
        }

        balitaInfo.classList.remove('d-none');
        balitaInfo.querySelector('[data-balita-name]').textContent = selectedOption.dataset.name;
        balitaInfo.querySelector('[data-balita-nik]').textContent = selectedOption.dataset.nik;
        balitaInfo.querySelector('[data-balita-gender]').textContent = selectedOption.dataset.gender;
        balitaInfo.querySelector('[data-balita-birth]').textContent = new Date(selectedOption.dataset.birth + 'T00:00:00').toLocaleDateString('id-ID');
        givenDateInput.min = selectedOption.dataset.birth;
        updateAgeAtImmunization();
    }

    function updateAgeAtImmunization() {
        const selectedOption = balitaSelect.options[balitaSelect.selectedIndex];
        if (!selectedOption.value || !givenDateInput.value || givenDateInput.value < selectedOption.dataset.birth) {
            ageAtImmunization.textContent = '—';
            return;
        }

        const birthDate = new Date(selectedOption.dataset.birth + 'T00:00:00');
        const givenDate = new Date(givenDateInput.value + 'T00:00:00');
        let months = ((givenDate.getFullYear() - birthDate.getFullYear()) * 12) + givenDate.getMonth() - birthDate.getMonth();
        if (givenDate.getDate() < birthDate.getDate()) months--;
        ageAtImmunization.textContent = Math.max(0, months) + ' bulan';
    }

    balitaSelect.addEventListener('change', updateBalitaInfo);
    givenDateInput.addEventListener('change', updateAgeAtImmunization);
    scheduleSelect.addEventListener('change', updateScheduleDetails);
    updateBalitaInfo();
    @if ($selectedSchedule)
        updateScheduleDetails();
    @endif
</script>
