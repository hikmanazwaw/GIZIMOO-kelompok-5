@extends('layouts.app')

@section('title', 'Data Posyandu')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Data Posyandu</h1>
            <p class="text-secondary mb-0">Kelola wilayah tugas kader dan cakupan profil kesehatan.</p>
        </div>
        <a href="{{ route('posyandus.create') }}" class="btn btn-gizimoo"><i class="bi bi-plus-lg me-1"></i> Tambah Posyandu</a>
    </div>
    <section class="card page-card">
        <div class="card-body p-3 p-lg-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Kode</th><th>Kader</th><th>Profil balita</th><th>Profil ibu</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($posyandus as $posyandu)
                            <tr>
                                <td>{{ $posyandu->name }}</td>
                                <td>{{ $posyandu->code }}</td>
                                <td>{{ $posyandu->users_count }}</td>
                                <td>{{ $posyandu->balitas_count }}</td>
                                <td>{{ $posyandu->ibu_hamils_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('posyandus.edit', $posyandu) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form action="{{ route('posyandus.destroy', $posyandu) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus Posyandu ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada Posyandu yang terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $posyandus->links('pagination::bootstrap-5') }}</div>
        </div>
    </section>
@endsection
