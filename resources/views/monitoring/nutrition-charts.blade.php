@extends('layouts.app')

@section('title', 'Grafik Pemantauan Gizi')

@section('content')
    @php
        $profileName = $selectedProfile
            ? (auth()->guest() && $selectedProfile->posyandu?->code !== \App\Models\Posyandu::SIMULATION_CODE
                ? ($category === 'balita' ? 'Profil balita terpublikasi' : 'Profil ibu terpublikasi')
                : ($category === 'balita' ? $selectedProfile->nama_anak : $selectedProfile->nama_ibu))
            : 'Profil belum dipilih';

        $latestWeight = $weightRecords->isNotEmpty()
            ? (float) $weightRecords->last()->berat_badan
            : null;
        $latestWeightRecord = $weightRecords->isNotEmpty() ? $weightRecords->last() : null;
        $latestHeight = $category === 'balita' && $heightRecords->isNotEmpty()
            ? (float) $heightRecords->last()->tinggi_badan
            : null;
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <p class="text-uppercase small fw-bold text-success mb-2">Pemantauan Gizi</p>
            <h1 class="h2 mb-1">Grafik Pemantauan Gizi</h1>
            <p class="text-secondary mb-0">Lihat perkembangan pengukuran balita dan ibu hamil berdasarkan riwayat yang tersimpan.</p>
        </div>
        <a href="{{ route('monitoring.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pemantauan
        </a>
    </div>

    <section class="card page-card mb-4">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('monitoring.nutrition-charts') }}" class="row g-3 align-items-end">
                <div class="col-12">
                    <label class="form-label fw-semibold mb-2">Kategori pemantauan</label>
                    <div class="d-flex flex-wrap gap-2" role="group" aria-label="Kategori grafik">
                        <a
                            href="{{ route('monitoring.nutrition-charts', ['category' => 'balita', 'range' => $range, 'from' => $from, 'to' => $to]) }}"
                            class="btn {{ $category === 'balita' ? 'btn-gizimoo' : 'btn-outline-success' }}"
                        >Balita</a>
                        <a
                            href="{{ route('monitoring.nutrition-charts', ['category' => 'ibu', 'range' => $range, 'from' => $from, 'to' => $to]) }}"
                            class="btn {{ $category === 'ibu' ? 'btn-gizimoo' : 'btn-outline-success' }}"
                        >Ibu Hamil</a>
                    </div>
                </div>

                <input type="hidden" name="category" value="{{ $category }}">

                <div class="col-12 col-md-4">
                    <label for="profile" class="form-label fw-semibold">Profil {{ $category === 'balita' ? 'balita' : 'ibu hamil' }}</label>
                    @if ($profiles->isNotEmpty())
                        <select id="profile" name="profile" class="form-select" onchange="this.form.submit()">
                            @foreach ($profiles as $profile)
                                @php
                                    $optionName = auth()->guest() && $profile->posyandu?->code !== \App\Models\Posyandu::SIMULATION_CODE
                                        ? ($category === 'balita' ? 'Profil balita terpublikasi' : 'Profil ibu terpublikasi')
                                        : ($category === 'balita' ? $profile->nama_anak : $profile->nama_ibu);
                                @endphp
                                <option value="{{ $profile->getKey() }}" @selected($selectedProfile?->getKey() === $profile->getKey())>{{ $optionName }}</option>
                            @endforeach
                        </select>
                    @else
                        <select id="profile" class="form-select" disabled>
                            <option>Belum ada profil tersedia</option>
                        </select>
                    @endif
                </div>

                <div class="col-12 col-md-3">
                    <label for="range" class="form-label fw-semibold">Rentang waktu</label>
                    <select id="range" name="range" class="form-select" onchange="this.form.submit()">
                        <option value="all" @selected($range === 'all')>Semua data</option>
                        <option value="1month" @selected($range === '1month')>1 bulan terakhir</option>
                        <option value="3months" @selected($range === '3months')>3 bulan terakhir</option>
                        <option value="6months" @selected($range === '6months')>6 bulan terakhir</option>
                        <option value="1year" @selected($range === '1year')>1 tahun terakhir</option>
                        <option value="custom" @selected($range === 'custom')>Rentang tanggal khusus</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="from" class="form-label fw-semibold">Tanggal mulai</label>
                    <input id="from" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-6 col-md-2">
                    <label for="to" class="form-label fw-semibold">Tanggal akhir</label>
                    <input id="to" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-12 col-md-1 d-grid">
                    <button type="submit" class="btn btn-gizimoo">Terapkan</button>
                </div>
            </form>
        </div>
    </section>

    @if ($profiles->isEmpty())
        <div class="alert alert-light border">Belum ada profil {{ $category === 'balita' ? 'balita' : 'ibu hamil' }} yang tersedia.</div>
    @else
        <section class="mb-4" aria-label="Ringkasan data pengukuran">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="card page-card h-100"><div class="card-body p-3">
                        <div class="small text-secondary">Profil dipilih</div>
                        <div class="fw-bold">{{ $profileName }}</div>
                    </div></div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card page-card h-100"><div class="card-body p-3">
                        <div class="small text-secondary">Jumlah pengukuran</div>
                        <div class="fw-bold">{{ number_format($weightRecords->count(), 0, ',', '.') }} pemeriksaan</div>
                    </div></div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card page-card h-100"><div class="card-body p-3">
                        <div class="small text-secondary">Pengukuran terbaru</div>
                        <div class="fw-bold">
                            @if ($latestWeightRecord)
                                {{ $latestWeightRecord->tanggal_pemeriksaan->format('d-m-Y') }}
                                &middot; {{ number_format($latestWeight, 2, ',', '.') }} kg
                            @else
                                Belum tersedia
                            @endif
                        </div>
                    </div></div>
                </div>
            </div>
        </section>

        <section class="mb-4" aria-label="Grafik pemantauan">
            <div class="row g-4">
                <div class="col-12 {{ $category === 'balita' ? 'col-lg-6' : '' }}">
                    @include('monitoring._nutrition_chart', [
                        'records' => $weightRecords,
                        'metric' => 'berat_badan',
                        'chartTitle' => $category === 'balita' ? 'Perkembangan Berat Badan Balita' : 'Perkembangan Berat Badan Ibu Hamil',
                        'chartUnit' => 'kg',
                        'axisLabel' => 'Berat badan (kg)',
                        'legendName' => 'Berat badan',
                        'profileName' => $profileName,
                    ])
                </div>
                @if ($category === 'balita')
                    <div class="col-12 col-lg-6">
                        @include('monitoring._nutrition_chart', [
                            'records' => $heightRecords,
                            'metric' => 'tinggi_badan',
                            'chartTitle' => 'Perkembangan Tinggi Badan Balita',
                            'chartUnit' => 'cm',
                            'axisLabel' => 'Tinggi badan (cm)',
                            'legendName' => 'Tinggi badan',
                            'profileName' => $profileName,
                        ])
                    </div>
                @endif
            </div>
        </section>

        @if ($selectedProfile)
            <div class="d-flex justify-content-between align-items-center gap-3 mt-4">
                <p class="small text-secondary mb-0">Sumber data: riwayat pengukuran yang tersimpan. Data merupakan simulasi untuk pemantauan dan bukan diagnosis medis.</p>
                <a href="{{ $category === 'balita' ? route('balita.show', $selectedProfile) : route('ibu-hamils.show', $selectedProfile) }}" class="btn btn-sm btn-outline-success text-nowrap">Lihat Detail Profil</a>
            </div>
        @endif
    @endif
@endsection
