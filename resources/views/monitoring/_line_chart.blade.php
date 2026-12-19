<section class="card page-card h-100">
    <div class="card-body p-3 p-lg-4">
        <h3 class="h6 mb-3">{{ $chartTitle }}</h3>
        @if (count($chartPoints) > 0)
            <div class="table-responsive">
                <svg viewBox="0 0 720 220" class="w-100" role="img" aria-label="{{ $chartTitle }} dari waktu ke waktu">
                    <line x1="24" y1="168" x2="696" y2="168" stroke="#dce5dc" stroke-width="2"></line>
                    <line x1="24" y1="36" x2="24" y2="168" stroke="#dce5dc" stroke-width="2"></line>
                    @if (count($chartPoints) > 1)
                        <polyline
                            points="{{ collect($chartPoints)->map(fn (array $point): string => $point['x'].','.$point['y'])->implode(' ') }}"
                            fill="none"
                            stroke="#287a52"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        ></polyline>
                    @endif
                    @foreach ($chartPoints as $point)
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="#287a52">
                            <title>{{ $point['label'] }}: {{ number_format($point['value'], 1, ',', '.') }} {{ $chartUnit }}</title>
                        </circle>
                    @endforeach
                    @foreach (array_slice($chartPoints, 0, 1) as $firstPoint)
                        <text x="{{ $firstPoint['x'] }}" y="198" font-size="12" text-anchor="start" fill="#52645a">{{ $firstPoint['label'] }}</text>
                    @endforeach
                    @foreach (array_slice($chartPoints, -1) as $lastPoint)
                        @if (count($chartPoints) > 1)
                            <text x="{{ $lastPoint['x'] }}" y="198" font-size="12" text-anchor="end" fill="#52645a">{{ $lastPoint['label'] }}</text>
                        @endif
                    @endforeach
                </svg>
            </div>
            <p class="small text-secondary mb-0">Nilai pengukuran tercatat dalam {{ $chartUnit }}.</p>
        @else
            <p class="text-secondary mb-0">Grafik akan tampil setelah tersedia lebih dari satu catatan pengukuran.</p>
        @endif
    </div>
</section>
