<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="mb-3">
        <label for="nik_anak" class="form-label">NIK Anak</label>
        <input
            type="text"
            class="form-control @error('nik_anak') is-invalid @enderror"
            id="nik_anak"
            name="nik_anak"
            value="{{ old('nik_anak', $balita?->nik_anak) }}"
            inputmode="numeric"
            minlength="16"
            maxlength="16"
            pattern="[0-9]{16}"
            required
        >
        @error('nik_anak')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nama_anak" class="form-label">Nama Anak</label>
        <input
            type="text"
            class="form-control @error('nama_anak') is-invalid @enderror"
            id="nama_anak"
            name="nama_anak"
            value="{{ old('nama_anak', $balita?->nama_anak) }}"
            maxlength="100"
            required
        >
        @error('nama_anak')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select
            class="form-select @error('jenis_kelamin') is-invalid @enderror"
            id="jenis_kelamin"
            name="jenis_kelamin"
            required
        >
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $balita?->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $balita?->jenis_kelamin) === 'Perempuan')>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
        <input
            type="date"
            class="form-control @error('tanggal_lahir') is-invalid @enderror"
            id="tanggal_lahir"
            name="tanggal_lahir"
            value="{{ old('tanggal_lahir', $balita?->tanggal_lahir?->format('Y-m-d')) }}"
            min="{{ now()->subYears(5)->format('Y-m-d') }}"
            max="{{ now()->format('Y-m-d') }}"
            required
        >
        @error('tanggal_lahir')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="nama_ibu" class="form-label">Nama Ibu</label>
        <input
            type="text"
            class="form-control @error('nama_ibu') is-invalid @enderror"
            id="nama_ibu"
            name="nama_ibu"
            value="{{ old('nama_ibu', $balita?->nama_ibu) }}"
            maxlength="100"
            required
        >
        @error('nama_ibu')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if (auth()->user()->isAdmin())
        <div class="form-check mb-4">
            <input type="hidden" name="is_public" value="0">
            <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1" @checked(old('is_public', $balita?->is_public))>
            <label class="form-check-label" for="is_public">Publikasikan pemantauan secara anonim</label>
            <div class="form-text">Aktifkan hanya setelah persetujuan keluarga. NIK dan identitas langsung tidak ditampilkan kepada pengunjung.</div>
            @error('is_public') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label for="posyandu_id" class="form-label">Posyandu cakupan</label>
            <select id="posyandu_id" name="posyandu_id" class="form-select @error('posyandu_id') is-invalid @enderror">
                <option value="">Belum ditetapkan</option>
                @foreach ($posyandus as $posyandu)
                    <option value="{{ $posyandu->id }}" @selected((string) old('posyandu_id', $balita?->posyandu_id) === (string) $posyandu->id)>{{ $posyandu->name }}</option>
                @endforeach
            </select>
            @error('posyandu_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('balita.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
