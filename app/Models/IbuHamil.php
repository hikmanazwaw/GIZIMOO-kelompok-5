<?php

namespace App\Models;

use Database\Factories\IbuHamilFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IbuHamil extends Model
{
    /** @use HasFactory<IbuHamilFactory> */
    use HasFactory;

    protected $fillable = [
        'nik_ibu',
        'nama_ibu',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'nama_suami',
        'kehamilan_ke',
        'hpht',
        'hpl',
        'golongan_darah',
        'berat_badan_awal',
        'tinggi_badan',
        'status_kehamilan',
        'catatan',
        'posyandu_id',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'hpht' => 'date',
            'hpl' => 'date',
            'kehamilan_ke' => 'integer',
            'berat_badan_awal' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
            'is_public' => 'boolean',
        ];
    }

    protected function umur(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->tanggal_lahir === null) {
                return null;
            }

            $umur = $this->tanggal_lahir->diff(now());

            return sprintf('%d tahun %d bulan', $umur->y, $umur->m);
        });
    }

    protected function usiaKehamilan(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->hpht === null) {
                return null;
            }

            $days = max(0, $this->hpht->diffInDays(now(), false));
            $weeks = intdiv($days, 7);
            $remainingDays = $days % 7;

            return sprintf('%d minggu %d hari', $weeks, $remainingDays);
        });
    }

    protected function perkiraanPersalinan(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->hpl?->format('d F Y'));
    }

    protected function hphtIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->hpht?->translatedFormat('d F Y'));
    }

    protected function hplIndonesia(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->hpl?->translatedFormat('d F Y'));
    }

    protected function identitas(): Attribute
    {
        return Attribute::get(fn (): array => [
            'nik' => $this->nik_ibu,
            'nama' => $this->nama_ibu,
            'tanggal_lahir' => $this->tanggal_lahir?->translatedFormat('d F Y'),
            'alamat' => $this->alamat,
            'no_hp' => $this->no_hp,
            'nama_suami' => $this->nama_suami,
        ]);
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(IbuImmunization::class);
    }

    public function maternalTetanusStatuses(): HasMany
    {
        return $this->hasMany(MaternalTetanusStatus::class)->latest('screened_at');
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function familyUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ibu_hamil_user');
    }

    public function ibuGrowthRecords(): HasMany
    {
        return $this->hasMany(IbuGrowthRecord::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }
}
