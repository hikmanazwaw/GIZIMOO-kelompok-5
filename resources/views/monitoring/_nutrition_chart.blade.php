@php
    $chartPoints = $records->map(function ($record) use ($metric): ?array {
        $value = $record->{$metric};
        if ($value === null) {
            return null;
        }

        return [
            'date' => $record->tanggal_pemeriksaan,
            'value' => (float) $value,
        ];
    })->filter()->values();

    $minimum = $chartPoints->isNotEmpty() ? $chartPoints->min('value') : null;
    $maximum = $chartPoints->isNotEmpty() ? $chartPoints->max('value') : null;
    $range = $minimum !== null && $maximum !== null ? max($maximum - $minimum, 1.0) : 1.0;
    $padding = $range * 0.15;
    $axisMinimum = $minimum !== null ? max(0, $minimum - $padding) : 0;
    $axisMaximum = $maximum !== null ? $maximum + $padding : 1;
    $axisRange = max($axisMaximum - $axisMinimum, 1.0);
    $left = 72;
    $right = 700;
    $top = 28;
    $bottom = 210;
    $plotWidth = $right - $left;
    $plotHeight = $bottom - $top;
    $lastIndex = max($chartPoints->count() - 1, 1);
@endphp

<section class="card page-card h-100">
    <div class="card-body p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h2 class="h5 mb-1">{{ $chartTitle }}</h2>
                <p class="small text-secondary mb-0">{{ $profileName }}</p>
            </div>
            <span class="badge text-bg-success-subtle text-success border border-success-subtle">
                <span class="d-inline-block rounded-circle bg-success me-1" style="width:.55rem;height:.55rem"></span>
                {{ $legendName }}
            </span>
        </div>

        @if ($chartPoints->isNotEmpty())
            <div class="table-responsive">
                <svg viewBox="0 0 720 250" class="w-100" style="min-width:520px" role="img" aria-label="{{ $chartTitle }} untuk {{ $profileName }}">
                    @for ($tick = 0; $tick <= 4; $tick++)
                        @php
                            $tickValue = $axisMinimum + (($axisMaximum - $axisMinimum) * $tick / 4);
                            $tickY = $bottom - (($tick / 4) * $plotHeight);
                        @endphp
                        <line x1="{{ $left }}" y1="{{ $tickY }}" x2="{{ $right }}" y2="{{ $tickY }}" stroke="#dce5dc" stroke-width="1"></line>
                        <text x="{{ $left - 10 }}" y="{{ $tickY + 4 }}" text-anchor="end" font-size="11" fill="#52645a">{{ number_format($tickValue, 1, ',', '.') }}</text>
                    @endfor
                    <line x1="{{ $left }}" y1="{{ $top }}" x2="{{ $left }}" y2="{{ $bottom }}" stroke="#aebaae" stroke-width="1"></line>
                    <line x1="{{ $left }}" y1="{{ $bottom }}" x2="{{ $right }}" y2="{{ $bottom }}" stroke="#aebaae" stroke-width="1"></line>

                    @php
                        $svgPoints = $chartPoints->map(function (array $point, int $index) use ($axisMinimum, $axisRange, $plotWidth, $plotHeight, $left, $bottom, $lastIndex): array {
                            return [
                                'x' => $chartPointsCount = $lastIndex > 1
                                    ? (int) round($left + ($plotWidth * $index / $lastIndex))
                                    : (int) round($left + ($plotWidth / 2)),
                                'y' => (int) round($bottom - ($plotHeight * (($point['value'] - $axisMinimum) / $axisRange))),
                                'date' => $point['date'],
                                'value' => $point['value'],
                            ];
                        })->all();
                    @endphp

                    @if (count($svgPoints) > 1)
                        <polyline
                            points="{{ collect($svgPoints)->map(fn (array $point): string => $point['x'].','.$point['y'])->implode(' ') }}"
                            fill="none"
                            stroke="#287a52"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        ></polyline>
                    @endif

                    @foreach ($svgPoints as $point)
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6" fill="#287a52" stroke="#fff" stroke-width="2">
                            <title>{{ $profileName }} | {{ $point['date']->translatedFormat('d F Y') }} | {{ number_format($point['value'], 2, ',', '.') }} {{ $chartUnit }}</title>
                        </circle>
                    @endforeach

                    @php
                        $labelIndexes = count($svgPoints) <= 5
                            ? array_keys($svgPoints)
                            : array_unique([
                                0,
                                (int) floor((count($svgPoints) - 1) * 0.25),
                                (int) floor((count($svgPoints) - 1) * 0.5),
                                (int) floor((count($svgPoints) - 1) * 0.75),
                                count($svgPoints) - 1,
                            ]);
                    @endphp
                    @foreach ($labelIndexes as $labelIndex)
                        @php $point = $svgPoints[$labelIndex]; @endphp
                        <text
                            x="{{ $point['x'] }}"
                            y="{{ $bottom + 24 }}"
                            text-anchor="{{ $labelIndex === 0 ? 'start' : ($labelIndex === count($svgPoints) - 1 ? 'end' : 'middle') }}"
                            font-size="11"
                            fill="#52645a"
                        >{{ $point['date']->format('d/m/Y') }}</text>
                    @endforeach

                    <text x="{{ ($left + $right) / 2 }}" y="248" text-anchor="middle" font-size="12" fill="#52645a">Tanggal pengukuran atau pemeriksaan</text>
                    <text x="18" y="{{ ($top + $bottom) / 2 }}" text-anchor="middle" font-size="12" fill="#52645a" transform="rotate(-90 18 {{ ($top + $bottom) / 2 }})">{{ $axisLabel }}</text>
                </svg>
            </div>
        @else
            <div class="alert alert-light border mb-0">Belum tersedia data pengukuran untuk profil dan rentang waktu yang dipilih.</div>
        @endif
    </div>
</section>
