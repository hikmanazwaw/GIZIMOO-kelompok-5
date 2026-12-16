<?php

namespace App\Models;

use Database\Factories\BalitaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Balita extends Model
{
    /** @use HasFactory<BalitaFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nik_anak',
        'nama_anak',
        'jenis_kelamin',
        'tanggal_lahir',
        'nama_ibu',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }

    protected function umur(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->tanggal_lahir === null) {
                return null;
            }

            $age = $this->tanggal_lahir->diff(now());

            if ($age->y > 0) {
                return sprintf('%d tahun %d bulan', $age->y, $age->m);
            }

            return sprintf('%d bulan', $age->m);
        });
    }
}
