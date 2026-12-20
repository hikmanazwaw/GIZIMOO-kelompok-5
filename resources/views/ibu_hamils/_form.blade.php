<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nik_ibu" class="form-label">NIK Ibu</label>
            <input type="text" class="form-control @error('nik_ibu') is-invalid @enderror" id="nik_ibu" name="nik_ibu" value="{{ old('nik_ibu', $ibuHamil?->nik_ibu) }}" inputmode="numeric" minlength="16" maxlength="16" pattern="[0-9]{16}" required>
            @error('nik_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="nama_ibu" class="form-label">Nama Ibu</label>
            <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $ibuHamil?->nama_ibu) }}" maxlength="100" required>
            @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $ibuHamil?->tanggal_lahir?->format('Y-m-d')) }}" max="{{ now()->subYears(15)->format('Y-m-d') }}" required>
            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp', $ibuHamil?->no_hp) }}" maxlength="15" required>
            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-8">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2" required>{{ old('alamat', $ibuHamil?->alamat) }}</textarea>
            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="nama_suami" class="form-label">Nama Suami</label>
            <input type="text" class="form-control @error('nama_suami') is-invalid @enderror" id="nama_suami" name="nama_suami" value="{{ old('nama_suami', $ibuHamil?->nama_suami) }}" maxlength="100">
            @error('nama_suami') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="kehamilan_ke" class="form-label">Urutan Kehamilan</label>
            <input type="number" class="form-control @error('kehamilan_ke') is-invalid @enderror" id="kehamilan_ke" name="kehamilan_ke" value="{{ old('kehamilan_ke', $ibuHamil?->kehamilan_ke) }}" min="1" max="20" required>
            @error('kehamilan_ke') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="hpht" class="form-label">HPHT</label>
            <input type="date" class="form-control @error('hpht') is-invalid @enderror" id="hpht" name="hpht" value="{{ old('hpht', $ibuHamil?->hpht?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
            @error('hpht') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="hpl" class="form-label">HPL</label>
            <input type="date" class="form-control @error('hpl') is-invalid @enderror" id="hpl" name="hpl" value="{{ old('hpl', $ibuHamil?->hpl?->format('Y-m-d')) }}" required>
            @error('hpl') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="golongan_darah" class="form-label">Golongan Darah</label>
            <select class="form-select @error('golongan_darah') is-invalid @enderror" id="golongan_darah" name="golongan_darah">
                <option value="">Tidak diketahui</option>
                @foreach(['A', 'B', 'AB', 'O'] as $golonganDarah)
                    <option value="{{ $golonganDarah }}" @selected(old('golongan_darah', $ibuHamil?->golongan_darah) === $golonganDarah)>{{ $golonganDarah }}</option>
                @endforeach
            </select>
            @error('golongan_darah') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="berat_badan_awal" class="form-label">Berat Badan Awal (kg)</label>
            <input type="number" step="0.01" class="form-control @error('berat_badan_awal') is-invalid @enderror" id="berat_badan_awal" name="berat_badan_awal" value="{{ old('berat_badan_awal', $ibuHamil?->berat_badan_awal) }}" min="20" max="200">
            @error('berat_badan_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
            <input type="number" step="0.01" class="form-control @error('tinggi_badan') is-invalid @enderror" id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan', $ibuHamil?->tinggi_badan) }}" min="100" max="220">
            @error('tinggi_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="status_kehamilan" class="form-label">Status Kehamilan</label>
            <select class="form-select @error('status_kehamilan') is-invalid @enderror" id="status_kehamilan" name="status_kehamilan" required>
                <option value="">Pilih status</option>
                @foreach(['Hamil', 'Melahirkan', 'Selesai'] as $status)
                    <option value="{{ $status }}" @selected(old('status_kehamilan', $ibuHamil?->status_kehamilan) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status_kehamilan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Usia Kehamilan Saat Ini</label>
            <input type="text" class="form-control" id="usia_kehamilan_preview" value="{{ $ibuHamil?->usia_kehamilan ?? '-' }}" readonly>
        </div>
        <div class="col-12">
            <label for="catatan" class="form-label">Catatan Tambahan</label>
            <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan', $ibuHamil?->catatan) }}</textarea>
            @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        @if (auth()->user()->isAdmin())
            <div class="col-12">
                <div class="form-check">
                    <input type="hidden" name="is_public" value="0">
                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1" @checked(old('is_public', $ibuHamil?->is_public))>
                    <label class="form-check-label" for="is_public">Publikasikan pemantauan secara anonim</label>
                    <div class="form-text">Aktifkan hanya setelah persetujuan ibu. NIK, kontak, dan identitas langsung tidak ditampilkan kepada pengunjung.</div>
                    @error('is_public') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <label for="posyandu_id" class="form-label">Posyandu cakupan</label>
                <select id="posyandu_id" name="posyandu_id" class="form-select @error('posyandu_id') is-invalid @enderror">
                    <option value="">Belum ditetapkan</option>
                    @foreach ($posyandus as $posyandu)
                        <option value="{{ $posyandu->id }}" @selected((string) old('posyandu_id', $ibuHamil?->posyandu_id) === (string) $posyandu->id)>{{ $posyandu->name }}</option>
                    @endforeach
                </select>
                @error('posyandu_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('ibu-hamils.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('hpht')?.addEventListener('change', function () {
        if (!this.value) return;
        const hpht = new Date(this.value + 'T00:00:00');
        hpht.setDate(hpht.getDate() + 280);
        document.getElementById('hpl').value = hpht.toISOString().slice(0, 10);

        const today = new Date();
        const days = Math.max(0, Math.floor((today - hphtOrigin(this.value)) / 86400000));
        document.getElementById('usia_kehamilan_preview').value =
            Math.floor(days / 7) + ' minggu ' + (days % 7) + ' hari';
    });

    function hphtOrigin(value) {
        return new Date(value + 'T00:00:00');
    }
</script>
@endpush
