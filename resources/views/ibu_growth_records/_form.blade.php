@php
    $selectedId = (string) old('ibu_hamil_id', $selectedIbuHamilId ?? $ibuGrowthRecord?->ibu_hamil_id ?? '');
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
            <label for="tanggal_pemeriksaan" class="form-label">Tanggal Pemeriksaan</label>
            <input type="date" class="form-control @error('tanggal_pemeriksaan') is-invalid @enderror" id="tanggal_pemeriksaan" name="tanggal_pemeriksaan" value="{{ old('tanggal_pemeriksaan', $ibuGrowthRecord?->tanggal_pemeriksaan?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
            @error('tanggal_pemeriksaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="usia_kehamilan" class="form-label">Usia Kehamilan <span class="text-secondary">(opsional)</span></label>
            <input type="text" class="form-control @error('usia_kehamilan') is-invalid @enderror" id="usia_kehamilan" name="usia_kehamilan" value="{{ old('usia_kehamilan', $ibuGrowthRecord?->usia_kehamilan) }}" maxlength="50" placeholder="Contoh: 16 minggu 2 hari">
            @error('usia_kehamilan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
            <input type="number" step="0.01" min="25" max="200" class="form-control @error('berat_badan') is-invalid @enderror" id="berat_badan" name="berat_badan" value="{{ old('berat_badan', $ibuGrowthRecord?->berat_badan) }}" required>
            @error('berat_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm) <span class="text-secondary">(opsional)</span></label>
            <input type="number" step="0.01" min="100" max="220" class="form-control @error('tinggi_badan') is-invalid @enderror" id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan', $ibuGrowthRecord?->tinggi_badan) }}">
            @error('tinggi_badan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="lingkar_lengan_atas" class="form-label">Lingkar Lengan Atas / LiLA (cm)</label>
            <input type="number" step="0.1" min="10" max="60" class="form-control @error('lingkar_lengan_atas') is-invalid @enderror" id="lingkar_lengan_atas" name="lingkar_lengan_atas" value="{{ old('lingkar_lengan_atas', $ibuGrowthRecord?->lingkar_lengan_atas) }}" required>
            @error('lingkar_lengan_atas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="tekanan_darah" class="form-label">Tekanan Darah <span class="text-secondary">(opsional)</span></label>
            <input type="text" maxlength="20" class="form-control @error('tekanan_darah') is-invalid @enderror" id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah', $ibuGrowthRecord?->tekanan_darah) }}" placeholder="Contoh: 120/80">
            @error('tekanan_darah')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="kadar_hb" class="form-label">Kadar Hb (g/dL) <span class="text-secondary">(opsional)</span></label>
            <input type="number" step="0.1" min="3" max="20" class="form-control @error('kadar_hb') is-invalid @enderror" id="kadar_hb" name="kadar_hb" value="{{ old('kadar_hb', $ibuGrowthRecord?->kadar_hb) }}">
            @error('kadar_hb')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label for="status_gizi" class="form-label">Status Gizi</label>
            <select class="form-select @error('status_gizi') is-invalid @enderror" id="status_gizi" name="status_gizi" required>
                <option value="">Pilih status gizi</option>
                @foreach (['Normal', 'Risiko KEK', 'KEK'] as $status)
                    <option value="{{ $status }}" @selected(old('status_gizi', $ibuGrowthRecord?->status_gizi) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status_gizi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small id="lila-suggestion" class="text-secondary"></small>
        </div>
    </div>

    <fieldset class="mb-3">
        <legend class="form-label fs-6">Pemberian TTD</legend>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pemberian_ttd" id="pemberian_ttd_ya" value="1" @checked((bool) old('pemberian_ttd', $ibuGrowthRecord?->pemberian_ttd))>
            <label class="form-check-label" for="pemberian_ttd_ya">Ya, Diberikan</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="pemberian_ttd" id="pemberian_ttd_tidak" value="0" @checked(! (bool) old('pemberian_ttd', $ibuGrowthRecord?->pemberian_ttd))>
            <label class="form-check-label" for="pemberian_ttd_tidak">Tidak Diberikan</label>
        </div>
        @error('pemberian_ttd')<div class="text-danger small">{{ $message }}</div>@enderror
    </fieldset>

    <div class="mb-4">
        <label for="catatan" class="form-label">Catatan <span class="text-secondary">(opsional)</span></label>
        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $ibuGrowthRecord?->catatan) }}</textarea>
        @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('ibu-growth-records.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

@push('scripts')
<script>
    const ibuSelect = document.getElementById('ibu_hamil_id');
    const checkDateInput = document.getElementById('tanggal_pemeriksaan');
    const pregnancyAgeInput = document.getElementById('usia_kehamilan');
    const lilaInput = document.getElementById('lingkar_lengan_atas');
    const statusSelect = document.getElementById('status_gizi');
    const lilaSuggestion = document.getElementById('lila-suggestion');
    const ibuInfo = document.getElementById('ibu-info');

    function formatIndonesianDate(dateString) {
        if (!dateString) return '';
        return new Date(dateString + 'T00:00:00').toLocaleDateString('id-ID');
    }

    function updateIbuInfo() {
        const option = ibuSelect.options[ibuSelect.selectedIndex];
        if (!option.value) {
            ibuInfo.classList.add('d-none');
            checkDateInput.removeAttribute('min');
            pregnancyAgeInput.value = '';
            return;
        }

        ibuInfo.classList.remove('d-none');
        ibuInfo.querySelector('[data-ibu-name]').textContent = option.dataset.name;
        ibuInfo.querySelector('[data-ibu-nik]').textContent = option.dataset.nik;
        ibuInfo.querySelector('[data-ibu-hpht]').textContent = formatIndonesianDate(option.dataset.hpht);
        ibuInfo.querySelector('[data-ibu-hpl]').textContent = formatIndonesianDate(option.dataset.hpl);
        checkDateInput.min = option.dataset.hpht;
        calculatePregnancyAge();
    }

    function calculatePregnancyAge() {
        const option = ibuSelect.options[ibuSelect.selectedIndex];
        if (!option.value || !checkDateInput.value || checkDateInput.value < option.dataset.hpht) return;

        const hpht = new Date(option.dataset.hpht + 'T00:00:00');
        const checkDate = new Date(checkDateInput.value + 'T00:00:00');
        const days = Math.max(0, Math.floor((checkDate - hpht) / 86400000));
        pregnancyAgeInput.value = Math.floor(days / 7) + ' minggu ' + (days % 7) + ' hari';
    }

    function suggestLilaStatus() {
        const lila = Number.parseFloat(lilaInput.value);
        if (!Number.isFinite(lila)) {
            lilaSuggestion.textContent = '';
            return;
        }

        if (lila < 23.5) {
            lilaSuggestion.textContent = 'Saran berdasarkan LiLA: Risiko KEK';
            if (!statusSelect.value) statusSelect.value = 'Risiko KEK';
        } else {
            lilaSuggestion.textContent = 'Saran berdasarkan LiLA: Normal';
            if (!statusSelect.value) statusSelect.value = 'Normal';
        }
    }

    ibuSelect.addEventListener('change', updateIbuInfo);
    checkDateInput.addEventListener('change', calculatePregnancyAge);
    lilaInput.addEventListener('input', suggestLilaStatus);
    updateIbuInfo();
    suggestLilaStatus();
</script>
@endpush
