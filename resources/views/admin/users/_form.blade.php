@php
    $selectedBalitaIds = old('balita_ids', $user->balitas->pluck('id')->all());
    $selectedIbuHamilIds = old('ibu_hamil_ids', $user->ibuHamils->pluck('id')->all());
    $selectedBidanId = old('bidan_id', $user->bidan?->id);
@endphp
<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" maxlength="255" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" maxlength="255" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="role" class="form-label">Peran</label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">Pilih peran</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                <option value="kader" @selected(old('role', $user->role) === 'kader')>Kader Posyandu</option>
                <option value="keluarga" @selected(old('role', $user->role) === 'keluarga')>Keluarga</option>
                <option value="bidan" @selected(old('role', $user->role) === 'bidan')>Bidan</option>
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="bidan_id" class="form-label">Profil bidan (wajib untuk akun bidan)</label>
            <select id="bidan_id" name="bidan_id" class="form-select @error('bidan_id') is-invalid @enderror">
                <option value="">Pilih profil bidan</option>
                @foreach ($bidans as $bidan)
                    <option value="{{ $bidan->id }}" @selected((string) $selectedBidanId === (string) $bidan->id)>{{ $bidan->nama_bidan }}</option>
                @endforeach
            </select>
            @error('bidan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="posyandu_id" class="form-label">Posyandu tugas (wajib untuk kader)</label>
            <select id="posyandu_id" name="posyandu_id" class="form-select @error('posyandu_id') is-invalid @enderror">
                <option value="">Tidak ditetapkan</option>
                @foreach ($posyandus as $posyandu)
                    <option value="{{ $posyandu->id }}" @selected((string) old('posyandu_id', $user->posyandu_id) === (string) $posyandu->id)>{{ $posyandu->name }} ({{ $posyandu->code }})</option>
                @endforeach
            </select>
            @error('posyandu_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="password" class="form-label">{{ $user->exists ? 'Kata sandi baru (opsional)' : 'Kata sandi (minimal 12 karakter)' }}</label>
            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" @required(! $user->exists)>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" @required(! $user->exists)>
        </div>

        <div class="col-12">
            <fieldset class="border rounded-3 p-3">
                <legend class="float-none w-auto px-2 fs-6 fw-semibold">Profil balita yang dapat dilihat keluarga</legend>
                @forelse ($balitas as $balita)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="balita_ids[]" value="{{ $balita->id }}" id="balita_{{ $balita->id }}" @checked(in_array($balita->id, $selectedBalitaIds))>
                        <label class="form-check-label" for="balita_{{ $balita->id }}">{{ $balita->nama_anak }} — NIK {{ $balita->nik_anak }}</label>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada profil balita untuk ditautkan.</p>
                @endforelse
                @error('balita_ids.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            </fieldset>
        </div>
        <div class="col-12">
            <fieldset class="border rounded-3 p-3">
                <legend class="float-none w-auto px-2 fs-6 fw-semibold">Profil ibu hamil yang dapat dilihat keluarga</legend>
                @forelse ($ibuHamils as $ibuHamil)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ibu_hamil_ids[]" value="{{ $ibuHamil->id }}" id="ibu_{{ $ibuHamil->id }}" @checked(in_array($ibuHamil->id, $selectedIbuHamilIds))>
                        <label class="form-check-label" for="ibu_{{ $ibuHamil->id }}">{{ $ibuHamil->nama_ibu }} — NIK {{ $ibuHamil->nik_ibu }}</label>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada profil ibu hamil untuk ditautkan.</p>
                @endforelse
                @error('ibu_hamil_ids.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            </fieldset>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-gizimoo">{{ $submitLabel }}</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
