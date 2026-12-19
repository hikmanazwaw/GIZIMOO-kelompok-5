<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class GrowthChartPresenter
{
    /**
     * @param  Collection<int, Model>  $records
     * @return list<array{x: int, y: int, value: float, label: string}>
     */
    public function points(Collection $records, string $metric): array
    {
        $orderedRecords = $records
            ->filter(fn (Model $record): bool => $record->getAttribute($metric) !== null)
            ->sortBy(fn (Model $record): int => $record->getAttribute('tanggal_pemeriksaan')->getTimestamp())
            ->values();

        if ($orderedRecords->isEmpty()) {
            return [];
        }

        $values = $orderedRecords->map(fn (Model $record): float => (float) $record->getAttribute($metric));
        $minimum = $values->min();
        $maximum = $values->max();
        $range = max($maximum - $minimum, 1.0);
        $lastIndex = max($orderedRecords->count() - 1, 1);

        return $orderedRecords->map(function (Model $record, int $index) use ($values, $minimum, $range, $lastIndex): array {
            $date = $record->getAttribute('tanggal_pemeriksaan');
            $value = $values->get($index);

            return [
                'x' => (int) round(24 + (672 * $index / $lastIndex)),
                'y' => (int) round(168 - (132 * ($value - $minimum) / $range)),
                'value' => $value,
                'label' => $date->format('d/m/Y'),
            ];
        })->all();
    }
}
