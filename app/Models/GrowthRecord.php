<?php

namespace App\Models;

use Database\Factories\GrowthRecordFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthRecord extends Model
{
    public const STATUS_OPTIONS = [
        'Gizi Baik',
        'Gizi Buruk',
        'Gizi Kurang',
        'Gizi Lebih',
    ];

    /** @use HasFactory<GrowthRecordFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'balita_id',
        'tanggal_pemeriksaan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'status_gizi',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'lingkar_kepala' => 'decimal:2',
        ];
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    protected function namaAnak(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->balita?->nama_anak);
    }

    protected function nikAnak(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->balita?->nik_anak);
    }

    protected function usiaSaatPemeriksaanBulan(): Attribute
    {
        return Attribute::get(function (): ?int {
            if ($this->balita === null || $this->tanggal_pemeriksaan->lt($this->balita->tanggal_lahir)) {
                return null;
            }

            $age = $this->balita->tanggal_lahir->diff($this->tanggal_pemeriksaan);

            return ($age->y * 12) + $age->m;
        });
    }
}
