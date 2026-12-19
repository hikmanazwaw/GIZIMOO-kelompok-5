<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="immunization_type_id" class="form-label">Jenis imunisasi</label>
            <select id="immunization_type_id" name="immunization_type_id" required class="form-select @error('immunization_type_id') is-invalid @enderror">
                <option value="">Pilih jenis</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @selected((string) old('immunization_type_id', $schedule->immunization_type_id) === (string) $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
            @error('immunization_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="record_name" class="form-label">Nama dalam riwayat</label>
            <input id="record_name" name="record_name" value="{{ old('record_name', $schedule->record_name) }}" required maxlength="100" class="form-control @error('record_name') is-invalid @enderror">
            @error('record_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="dose" class="form-label">Dosis</label>
            <input id="dose" name="dose" value="{{ old('dose', $schedule->dose) }}" required maxlength="50" class="form-control @error('dose') is-invalid @enderror">
            @error('dose')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="record_type" class="form-label">Jenis layanan</label>
            <input id="record_type" name="record_type" value="{{ old('record_type', $schedule->record_type) }}" required maxlength="50" class="form-control @error('record_type') is-invalid @enderror">
            @error('record_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="sort_order" class="form-label">Urutan tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $schedule->sort_order) }}" min="0" max="65535" required class="form-control @error('sort_order') is-invalid @enderror">
            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="age_value" class="form-label">Angka usia acuan</label>
            <input type="number" id="age_value" name="age_value" value="{{ old('age_value', $schedule->age_value) }}" min="0" max="240" required class="form-control @error('age_value') is-invalid @enderror">
            @error('age_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="age_unit" class="form-label">Satuan usia</label>
            <select id="age_unit" name="age_unit" required class="form-select @error('age_unit') is-invalid @enderror">
                @foreach (['jam', 'hari', 'minggu', 'bulan', 'tahun'] as $unit)
                    <option value="{{ $unit }}" @selected(old('age_unit', $schedule->age_unit) === $unit)>{{ ucfirst($unit) }}</option>
                @endforeach
            </select>
            @error('age_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4">
            <label for="region" class="form-label">Cakupan wilayah</label>
            <input id="region" name="region" value="{{ old('region', $schedule->region) }}" required maxlength="120" class="form-control @error('region') is-invalid @enderror">
            @error('region')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="condition_note" class="form-label">Kondisi atau catatan pelaksanaan</label>
            <textarea id="condition_note" name="condition_note" rows="2" class="form-control @error('condition_note') is-invalid @enderror">{{ old('condition_note', $schedule->condition_note) }}</textarea>
            @error('condition_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="guideline_version" class="form-label">Versi pedoman</label>
            <input id="guideline_version" name="guideline_version" value="{{ old('guideline_version', $schedule->guideline_version) }}" required maxlength="160" class="form-control @error('guideline_version') is-invalid @enderror">
            @error('guideline_version')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="source_checked_at" class="form-label">Tanggal sumber diperiksa</label>
            <input type="date" id="source_checked_at" name="source_checked_at" value="{{ old('source_checked_at', $schedule->source_checked_at?->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" required class="form-control @error('source_checked_at') is-invalid @enderror">
            @error('source_checked_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="source_title" class="form-label">Judul sumber resmi</label>
            <input id="source_title" name="source_title" value="{{ old('source_title', $schedule->source_title) }}" required maxlength="255" class="form-control @error('source_title') is-invalid @enderror">
            @error('source_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="source_url" class="form-label">URL sumber</label>
            <input type="url" id="source_url" name="source_url" value="{{ old('source_url', $schedule->source_url) }}" required maxlength="2048" class="form-control @error('source_url') is-invalid @enderror">
            @error('source_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="is_active" class="form-label">Status konfigurasi</label>
            <select id="is_active" name="is_active" required class="form-select @error('is_active') is-invalid @enderror">
                <option value="1" @selected((string) old('is_active', $schedule->is_active ? '1' : '0') === '1')>Aktif</option>
                <option value="0" @selected((string) old('is_active', $schedule->is_active ? '1' : '0') === '0')>Nonaktif</option>
            </select>
            @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('immunization-schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
