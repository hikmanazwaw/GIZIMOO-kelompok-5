<form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif
    <div class="mb-3">
        <label for="name" class="form-label">Nama Posyandu</label>
        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $posyandu->name) }}" maxlength="120" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="code" class="form-label">Kode Posyandu</label>
        <input id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $posyandu->code) }}" maxlength="40" pattern="[A-Za-z0-9_-]+" required>
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-4">
        <label for="address" class="form-label">Alamat (opsional)</label>
        <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="3" maxlength="2000">{{ old('address', $posyandu->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-gizimoo" type="submit">{{ $submitLabel }}</button>
        <a href="{{ route('posyandus.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
