<?php

namespace App\Models;

use Database\Factories\IbuImmunizationFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IbuImmunization extends Model
{
    /** @use HasFactory<IbuImmunizationFactory> */
    use HasFactory;

    protected $fillable = [
        'ibu_hamil_id',
        'nama_imunisasi',
        'jenis_imunisasi',
        'dosis',
        'tanggal_pemberian',
        'usia_kehamilan_saat_imunisasi',
        'lokasi_pemberian',
        'tanggal_imunisasi_berikutnya',
        'tanggal_jadwal',
        'pengingat_hari',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemberian' => 'date',
            'tanggal_imunisasi_berikutnya' => 'date',
            'tanggal_jadwal' => 'date',
            'pengingat_hari' => 'integer',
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

    protected function tanggalPemberianIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->tanggal_pemberian
            ?->translatedFormat('d F Y'));
    }

    protected function tanggalBerikutnyaIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->tanggal_imunisasi_berikutnya
            ?->translatedFormat('d F Y'));
    }

    protected function usiaKehamilan(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->usia_kehamilan_saat_imunisasi);
    }
}
