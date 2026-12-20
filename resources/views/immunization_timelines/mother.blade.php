@extends('layouts.app')

@section('title', 'Imunisasi Ibu Hamil')

@section('content')
    @php
        $profileLabel = $ibuHamil->nama_ibu;
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <a href="{{ route('immunization-timelines.index') }}" class="text-decoration-none text-gizimoo">
                <i class="bi bi-arrow-left me-1"></i> Jadwal Imunisasi
            </a>
            <h1 class="h2 mt-3 mb-1">Imunisasi Ibu Hamil</h1>
            <p class="text-secondary mb-0">Riwayat dan hasil skrining tetanus. Jadwal tindak lanjut tidak dibuat otomatis.</p>
        </div>
        <a href="{{ route('ibu-hamils.show', $ibuHamil) }}" class="btn btn-outline-secondary">{{ $profileLabel }}</a>
    </div>

    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <h2 class="h5 mb-3">Identitas Ibu</h2>
            <div class="row g-3">
                <div class="col-6 col-lg-3"><div class="small text-secondary">Nama</div><div class="fw-semibold">{{ $profileLabel }}</div></div>
                @auth
                    <div class="col-6 col-lg-3"><div class="small text-secondary">NIK</div><div class="fw-semibold">{{ $ibuHamil->nik_ibu }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Tanggal lahir</div><div class="fw-semibold">{{ $ibuHamil->tanggal_lahir->translatedFormat('d F Y') }}</div></div>
                @endauth
                <div class="col-6 col-lg-3"><div class="small text-secondary">Status kehamilan</div><div class="fw-semibold">{{ $ibuHamil->status_kehamilan }}</div></div>
                @if ($ibuHamil->status_kehamilan === 'Hamil')
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Usia kehamilan</div><div class="fw-semibold">{{ $ibuHamil->usia_kehamilan ?? 'Belum dicatat' }}</div></div>
                    @auth <div class="col-6 col-lg-3"><div class="small text-secondary">Perkiraan persalinan</div><div class="fw-semibold">{{ $ibuHamil->hpl_indonesia ?? 'Belum dicatat' }}</div></div> @endauth
                @endif
                @auth
                <div class="col-6 col-lg-3"><div class="small text-secondary">Posyandu</div><div class="fw-semibold">{{ $ibuHamil->posyandu?->name ?? 'Belum ditentukan' }}</div></div>
                @endauth
            </div>
        </div>
    </section>

    @auth
    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between gap-3">
                <div>
                    <h2 class="h5 mb-1">Status Skrining Td/Tetanus Terakhir</h2>
                    <p class="text-secondary mb-0">Gunakan hasil riwayat yang telah diverifikasi tenaga kesehatan.</p>
                </div>
                @if ($latestAssessment)
                    @if ($latestAssessment->verified_bidan_id)
                        <span class="badge text-bg-success align-self-start">Diverifikasi bidan</span>
                    @else
                        <span class="badge text-bg-secondary align-self-start">Belum diverifikasi</span>
                    @endif
                @endif
            </div>

            @if ($latestAssessment)
                <div class="row g-3 mt-2">
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Status tercatat</div><div class="h5">{{ $latestAssessment->t_status }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Dosis terverifikasi</div><div class="h5">{{ $latestAssessment->verified_dose_count ?? 'Belum diketahui' }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Dosis terakhir</div><div class="h6">{{ $latestAssessment->last_dose_date?->translatedFormat('d F Y') ?? 'Belum dicatat' }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Skrining</div><div class="h6">{{ $latestAssessment->screened_at->translatedFormat('d F Y') }}</div></div>
                    <div class="col-6 col-lg-3"><div class="small text-secondary">Tindak lanjut yang direkomendasikan</div><div class="h6">{{ $latestAssessment->verified_bidan_id ? ($latestAssessment->recommended_next_dose_date?->translatedFormat('d F Y') ?? 'Tidak ditentukan') : 'Menunggu verifikasi' }}</div></div>
                    <div class="col-12 col-lg-6"><div class="small text-secondary">Bidan verifikator</div><div>{{ $latestAssessment->verifiedBidan?->nama_bidan ?? 'Belum dicatat' }}</div></div>
                    @if ($latestAssessment->verification_note)
                        <div class="col-12"><div class="small text-secondary">Catatan verifikasi</div><div>{{ $latestAssessment->verification_note }}</div></div>
                    @endif
                </div>
            @else
                <div class="alert alert-light border mt-3 mb-0">Belum ada hasil skrining Td/tetanus tercatat.</div>
            @endif
        </div>
    </section>
    @endauth

    @can('create', [App\Models\MaternalTetanusStatus::class, $ibuHamil])
        <section class="card page-card mb-5">
            <div class="card-body p-3 p-lg-4">
                <h2 class="h5 mb-1">Catat Hasil Skrining</h2>
                <p class="text-secondary">Tanggal tindak lanjut hanya dapat disimpan jika diverifikasi oleh bidan aktif.</p>

                <form action="{{ route('maternal-tetanus-statuses.store', $ibuHamil->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="t_status" class="form-label">Status Td</label>
                            <select id="t_status" name="t_status" class="form-select @error('t_status') is-invalid @enderror" required>
                                <option value="">Pilih status</option>
                                @foreach (['T1', 'T2', 'T3', 'T4', 'T5', 'Belum Diketahui'] as $status)
                                    <option value="{{ $status }}" @selected(old('t_status') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            @error('t_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="verified_dose_count" class="form-label">Jumlah dosis terverifikasi</label>
                            <input type="number" id="verified_dose_count" name="verified_dose_count" min="0" max="5" value="{{ old('verified_dose_count') }}" class="form-control @error('verified_dose_count') is-invalid @enderror">
                            @error('verified_dose_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="screened_at" class="form-label">Tanggal skrining</label>
                            <input type="date" id="screened_at" name="screened_at" max="{{ today()->format('Y-m-d') }}" value="{{ old('screened_at', today()->format('Y-m-d')) }}" required class="form-control @error('screened_at') is-invalid @enderror">
                            @error('screened_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="last_dose_date" class="form-label">Tanggal dosis terakhir</label>
                            <input type="date" id="last_dose_date" name="last_dose_date" max="{{ today()->format('Y-m-d') }}" value="{{ old('last_dose_date') }}" class="form-control @error('last_dose_date') is-invalid @enderror">
                            @error('last_dose_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="verified_bidan_id" class="form-label">Bidan verifikator</label>
                            <select id="verified_bidan_id" name="verified_bidan_id" class="form-select @error('verified_bidan_id') is-invalid @enderror">
                                <option value="">Belum diverifikasi</option>
                                @foreach ($bidans as $bidan)
                                    <option value="{{ $bidan->id }}" @selected((string) old('verified_bidan_id') === (string) $bidan->id)>{{ $bidan->nama_bidan }}</option>
                                @endforeach
                            </select>
                            @error('verified_bidan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="recommended_next_dose_date" class="form-label">Tanggal tindak lanjut rekomendasi</label>
                            <input type="date" id="recommended_next_dose_date" name="recommended_next_dose_date" value="{{ old('recommended_next_dose_date') }}" class="form-control @error('recommended_next_dose_date') is-invalid @enderror">
                            @error('recommended_next_dose_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="verification_note" class="form-label">Catatan skrining / verifikasi</label>
                            <textarea id="verification_note" name="verification_note" rows="3" class="form-control @error('verification_note') is-invalid @enderror">{{ old('verification_note') }}</textarea>
                            @error('verification_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button class="btn btn-gizimoo mt-3" type="submit">Simpan Hasil Skrining</button>
                </form>
            </div>
        </section>
    @endcan

    @auth
    <section class="mb-5" aria-labelledby="maternal-assessment-history">
        <h2 class="h4 mb-3" id="maternal-assessment-history">Riwayat Skrining Td/Tetanus</h2>
        <div class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th class="ps-3">Tanggal skrining</th><th>Status</th><th>Jumlah dosis</th><th>Dosis terakhir</th><th>Tindak lanjut</th><th>Verifikator</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($ibuHamil->maternalTetanusStatuses as $assessment)
                                <tr>
                                    <td class="ps-3">{{ $assessment->screened_at->translatedFormat('d F Y') }}</td>
                                    <td>{{ $assessment->t_status }}</td>
                                    <td>{{ $assessment->verified_dose_count ?? 'Tidak diketahui' }}</td>
                                    <td>{{ $assessment->last_dose_date?->translatedFormat('d F Y') ?? '-' }}</td>
                                    <td>{{ $assessment->verified_bidan_id ? ($assessment->recommended_next_dose_date?->translatedFormat('d F Y') ?? 'Tidak ditentukan') : 'Menunggu verifikasi' }}</td>
                                    <td>{{ $assessment->verifiedBidan?->nama_bidan ?? 'Belum diverifikasi' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat skrining.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    @endauth

    <section class="mb-5" aria-labelledby="maternal-tetanus-dose-history">
        <h2 class="h4 mb-3" id="maternal-tetanus-dose-history">Riwayat Dosis Td/Tetanus</h2>
        <div class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th class="ps-3">Nama vaksin</th><th>Dosis</th><th>Tanggal pemberian</th><th>Jarak dari catatan dosis sebelumnya</th><th>Fasilitas</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($tetanusHistory as $item)
                                <tr>
                                    <td class="ps-3">{{ $item->record->nama_imunisasi }}</td>
                                    <td>{{ $item->record->dosis ?: '-' }}</td>
                                    <td>{{ $item->record->tanggal_pemberian?->translatedFormat('d F Y') ?? 'Tanggal belum dicatat' }}</td>
                                    <td>{{ $item->interval_days !== null ? $item->interval_days.' hari' : '-' }}</td>
                                    <td>@auth {{ $item->record->lokasi_pemberian ?: '-' }} @else — @endauth</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada riwayat dosis Td/tetanus dalam catatan imunisasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <p class="form-text mt-2">Jarak di atas hanya menampilkan selisih tanggal historis, bukan rekomendasi interval atau jadwal dosis berikutnya.</p>
    </section>

    <section aria-labelledby="maternal-immunization-history">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
            <div>
                <h2 class="h4 mb-1" id="maternal-immunization-history">Riwayat Imunisasi dan Vaksinasi</h2>
                <p class="text-secondary mb-0">Jadwal hanya dicatat berdasarkan riwayat serta arahan tenaga kesehatan.</p>
            </div>
            @can('create', App\Models\IbuImmunization::class)
                <a href="{{ route('ibu-immunizations.create', ['ibu_hamil_id' => $ibuHamil->id]) }}" class="btn btn-gizimoo">Tambah Catatan</a>
            @endcan
        </div>
        <form method="GET" class="card page-card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="mother-search" class="form-label">Cari imunisasi</label>
                        <input type="search" id="mother-search" name="search" value="{{ $search }}" class="form-control" placeholder="Nama vaksin">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="mother-jenis" class="form-label">Jenis</label>
                        <select id="mother-jenis" name="jenis" class="form-select">
                            <option value="">Semua jenis</option>
                            @foreach ($jenisOptions as $jenisOption)
                                <option value="{{ $jenisOption }}" @selected($jenisFilter === $jenisOption)>{{ $jenisOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="mother-status" class="form-label">Status</label>
                        <select id="mother-status" name="status" class="form-select">
                            <option value="">Semua status</option>
                            @foreach (['Belum Diberikan', 'Sudah Diberikan', 'Terlewat', 'Perlu Tindak Lanjut', 'Belum Dijadwalkan'] as $statusOption)
                                <option value="{{ $statusOption }}" @selected($statusFilter === $statusOption)>{{ $statusOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="mother-from" class="form-label">Dari tanggal</label>
                        <input type="date" id="mother-from" name="from" value="{{ $from?->format('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="mother-to" class="form-label">Sampai tanggal</label>
                        <input type="date" id="mother-to" name="to" value="{{ $to?->format('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-12 col-md-1 d-grid">
                        <button type="submit" class="btn btn-gizimoo">Cari</button>
                    </div>
                </div>
            </form>
        <div class="card page-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th class="ps-3">Imunisasi / vaksinasi</th><th>Dosis</th><th>Tanggal pemberian</th><th>Tanggal berikutnya</th><th>Status</th><th>Fasilitas</th><th class="text-end pe-3">Detail</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($ibuHamil->immunizations as $record)
                                @php
                                    $badgeClass = match ($record->status) {
                                        'Sudah Diberikan' => 'success',
                                        'Terjadwal' => 'primary',
                                        'Terlambat' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="ps-3">{{ $record->nama_imunisasi }}</td>
                                    <td>{{ $record->dosis ?: '-' }}</td>
                                    <td>{{ $record->tanggal_pemberian?->translatedFormat('d F Y') ?? '-' }}</td>
                                    <td>{{ $record->tanggal_imunisasi_berikutnya?->translatedFormat('d F Y') ?? '-' }}</td>
                                    <td><span class="badge text-bg-{{ $badgeClass }}">{{ $record->status }}</span></td>
                                    <td>@auth {{ $record->lokasi_pemberian ?: '-' }} @else — @endauth</td>
                                    <td class="text-end pe-3"><a href="{{ route('ibu-immunizations.show', $record) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada imunisasi atau vaksinasi tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <div class="alert alert-info mt-4 mb-0" role="note">
        Data jadwal dan riwayat imunisasi yang ditampilkan merupakan data simulasi untuk keperluan demonstrasi dan pengujian sistem.
    </div>
@endsection
