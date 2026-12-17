<?php

namespace App\Models;

use Database\Factories\IbuGrowthRecordFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IbuGrowthRecord extends Model
{
    /** @use HasFactory<IbuGrowthRecordFactory> */
    use HasFactory;

    protected $fillable = [
        'ibu_hamil_id',
        'tanggal_pemeriksaan',
        'usia_kehamilan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_lengan_atas',
        'tekanan_darah',
        'kadar_hb',
        'pemberian_ttd',
        'status_gizi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeriksaan' => 'date',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'lingkar_lengan_atas' => 'decimal:1',
            'kadar_hb' => 'decimal:1',
            'pemberian_ttd' => 'boolean',
        ];
    }

    public function ibuHamil(): BelongsTo
    {
        return $this->belongsTo(IbuHamil::class);
    }

    protected function namaIbu(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->ibuHamil?->nama_ibu);
    }

    protected function nikIbu(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->ibuHamil?->nik_ibu);
    }

    protected function tanggalPemeriksaanIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->tanggal_pemeriksaan
            ?->translatedFormat('d F Y'));
    }

    protected function pemberianTtdText(): Attribute
    {
        return Attribute::get(fn (): string => $this->pemberian_ttd
            ? 'Ya, Diberikan'
            : 'Tidak Diberikan');
    }
}
