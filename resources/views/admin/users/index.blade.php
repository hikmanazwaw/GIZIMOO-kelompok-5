@extends('layouts.app')

@section('title', 'Akun Pengguna')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Akun Pengguna</h1>
            <p class="text-secondary mb-0">Kelola akses admin, kader Posyandu, keluarga, dan bidan.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-gizimoo"><i class="bi bi-person-plus me-1"></i> Tambah Akun</a>
    </div>

    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end mb-4">
                <div class="col-md">
                    <label class="form-label" for="search">Cari nama atau email</label>
                    <input type="search" class="form-control" id="search" name="search" value="{{ $search }}">
                </div>
                <div class="col-sm-6 col-md-3">
                    <label class="form-label" for="role">Peran</label>
                    <select class="form-select" id="role" name="role">
                        <option value="">Semua peran</option>
                        @foreach (['admin' => 'Administrator', 'kader' => 'Kader Posyandu', 'keluarga' => 'Keluarga', 'bidan' => 'Bidan'] as $value => $label)
                            <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-auto d-flex gap-2">
                    <button class="btn btn-outline-success" type="submit">Cari</button>
                    @if ($search !== '' || $role !== '')
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Profil/Posyandu</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ['admin' => 'Administrator', 'kader' => 'Kader Posyandu', 'keluarga' => 'Keluarga', 'bidan' => 'Bidan'][$user->role] ?? $user->role }}</td>
                                <td>{{ $user->bidan?->nama_bidan ?? $user->posyandu?->name ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" @disabled(auth()->user()->is($user))>Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada akun pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection
