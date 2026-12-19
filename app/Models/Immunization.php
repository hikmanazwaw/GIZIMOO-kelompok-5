<?php

namespace App\Models;

use Database\Factories\ImmunizationFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Immunization extends Model
{
    /** @use HasFactory<ImmunizationFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'balita_id',
        'immunization_schedule_id',
        'nama_imunisasi',
        'jenis_imunisasi',
        'dosis',
        'tanggal_pemberian',
        'usia_pemberian',
        'lokasi_pemberian',
        'tanggal_imunisasi_berikutnya',
        'tanggal_jadwal',
        'pengingat_hari',
        'status',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'immunization_schedule_id' => 'integer',
            'tanggal_pemberian' => 'date',
            'tanggal_imunisasi_berikutnya' => 'date',
            'tanggal_jadwal' => 'date',
            'pengingat_hari' => 'integer',
        ];
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function immunizationSchedule(): BelongsTo
    {
        return $this->belongsTo(ImmunizationSchedule::class);
    }

    protected function namaAnak(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->balita?->nama_anak);
    }

    protected function nikAnak(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->balita?->nik_anak);
    }

    protected function usiaSaatImunisasiBulan(): Attribute
    {
        return Attribute::get(function (): ?int {
            if ($this->balita === null || $this->tanggal_pemberian === null
                || $this->tanggal_pemberian->lt($this->balita->tanggal_lahir)) {
                return null;
            }

            $age = $this->balita->tanggal_lahir->diff($this->tanggal_pemberian);

            return ($age->y * 12) + $age->m;
        });
    }

    protected function jadwalBerikutnyaIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->tanggal_imunisasi_berikutnya
            ?->translatedFormat('d F Y'));
    }
}
