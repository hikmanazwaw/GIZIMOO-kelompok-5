@php
    $selectedId = (string) old('balita_id', $selectedBalitaId ?? $growthRecord?->balita_id ?? '');
    $selectedBalita = $balitas->first(fn ($balita) => (string) $balita->id === $selectedId);
    $selectedStatus = old('status_gizi', $growthRecord?->status_gizi);
@endphp

<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="mb-3">
        <label for="balita_id" class="form-label">Balita</label>
        <select
            class="form-select @error('balita_id') is-invalid @enderror"
            id="balita_id"
            name="balita_id"
            required
        >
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

    <div id="balita-info" class="alert alert-info {{ $selectedBalita ? '' : 'd-none' }}" aria-live="polite">
        <strong>Identitas balita</strong>
        <div>Nama: <span data-balita-name>{{ $selectedBalita?->nama_anak }}</span></div>
        <div>NIK: <span data-balita-nik>{{ $selectedBalita?->nik_anak }}</span></div>
        <div>Jenis kelamin: <span data-balita-gender>{{ $selectedBalita?->jenis_kelamin }}</span></div>
        <div>Tanggal lahir: <span data-balita-birth>{{ $selectedBalita?->tanggal_lahir?->format('d-m-Y') }}</span></div>
        <div>Usia saat pemeriksaan: <span data-balita-age>—</span></div>
    </div>

    <div class="mb-3">
        <label for="tanggal_pemeriksaan" class="form-label">Tanggal Pemeriksaan</label>
        <input
            type="date"
            class="form-control @error('tanggal_pemeriksaan') is-invalid @enderror"
            id="tanggal_pemeriksaan"
            name="tanggal_pemeriksaan"
            value="{{ old('tanggal_pemeriksaan', isset($growthRecord) ? $growthRecord->tanggal_pemeriksaan->format('Y-m-d') : now()->format('Y-m-d')) }}"
            min="{{ $selectedBalita?->tanggal_lahir?->format('Y-m-d') }}"
            max="{{ now()->format('Y-m-d') }}"
            required
        >
        @error('tanggal_pemeriksaan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
            <input
                type="number"
                step="0.01"
                min="0.5"
                max="40"
                class="form-control @error('berat_badan') is-invalid @enderror"
                id="berat_badan"
                name="berat_badan"
                value="{{ old('berat_badan', $growthRecord?->berat_badan) }}"
                required
            >
            @error('berat_badan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
            <input
                type="number"
                step="0.01"
                min="20"
                max="150"
                class="form-control @error('tinggi_badan') is-invalid @enderror"
                id="tinggi_badan"
                name="tinggi_badan"
                value="{{ old('tinggi_badan', $growthRecord?->tinggi_badan) }}"
                required
            >
            @error('tinggi_badan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="lingkar_kepala" class="form-label">Lingkar Kepala (cm) <span class="text-secondary">(opsional)</span></label>
            <input
                type="number"
                step="0.01"
                min="20"
                max="60"
                class="form-control @error('lingkar_kepala') is-invalid @enderror"
                id="lingkar_kepala"
                name="lingkar_kepala"
                value="{{ old('lingkar_kepala', $growthRecord?->lingkar_kepala) }}"
            >
            @error('lingkar_kepala')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="status_gizi" class="form-label">Status Gizi</label>
        <select
            class="form-select @error('status_gizi') is-invalid @enderror"
            id="status_gizi"
            name="status_gizi"
            required
        >
            <option value="">Pilih status gizi</option>
            @foreach (\App\Models\GrowthRecord::STATUS_OPTIONS as $status)
                <option value="{{ $status }}" @selected($selectedStatus === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status_gizi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Isi berdasarkan hasil penilaian petugas kesehatan.</div>
    </div>

    <div class="mb-4">
        <label for="catatan" class="form-label">Catatan <span class="text-secondary">(opsional)</span></label>
        <textarea
            class="form-control @error('catatan') is-invalid @enderror"
            id="catatan"
            name="catatan"
            rows="3"
        >{{ old('catatan', $growthRecord?->catatan) }}</textarea>
        @error('catatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('growth-records.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

<script>
    const balitaSelect = document.getElementById('balita_id');
    const examDateInput = document.getElementById('tanggal_pemeriksaan');
    const balitaInfo = document.getElementById('balita-info');
    const ageAtExam = balitaInfo.querySelector('[data-balita-age]');

    function updateBalitaInfo() {
        const selectedOption = balitaSelect.options[balitaSelect.selectedIndex];

        if (!selectedOption.value) {
            balitaInfo.classList.add('d-none');
            examDateInput.removeAttribute('min');
            ageAtExam.textContent = '—';

            return;
        }

        balitaInfo.classList.remove('d-none');
        balitaInfo.querySelector('[data-balita-name]').textContent = selectedOption.dataset.name;
        balitaInfo.querySelector('[data-balita-nik]').textContent = selectedOption.dataset.nik;
        balitaInfo.querySelector('[data-balita-gender]').textContent = selectedOption.dataset.gender;
        balitaInfo.querySelector('[data-balita-birth]').textContent = new Date(selectedOption.dataset.birth + 'T00:00:00').toLocaleDateString('id-ID');
        examDateInput.min = selectedOption.dataset.birth;

        if (!examDateInput.value || examDateInput.value < selectedOption.dataset.birth) {
            examDateInput.value = selectedOption.dataset.birth;
        }

        updateAgeAtExam();
    }

    function updateAgeAtExam() {
        const selectedOption = balitaSelect.options[balitaSelect.selectedIndex];

        if (!selectedOption.value || !examDateInput.value || examDateInput.value < selectedOption.dataset.birth) {
            ageAtExam.textContent = '—';

            return;
        }

        const birthDate = new Date(selectedOption.dataset.birth + 'T00:00:00');
        const examDate = new Date(examDateInput.value + 'T00:00:00');
        let months = ((examDate.getFullYear() - birthDate.getFullYear()) * 12)
            + examDate.getMonth()
            - birthDate.getMonth();

        if (examDate.getDate() < birthDate.getDate()) {
            months--;
        }

        ageAtExam.textContent = Math.max(0, months) + ' bulan';
    }

    balitaSelect.addEventListener('change', updateBalitaInfo);
    examDateInput.addEventListener('change', updateAgeAtExam);
    updateBalitaInfo();
</script>
