<?php

namespace App\Models;

use Database\Factories\BalitaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
        'posyandu_id',
        'is_public',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'is_public' => 'boolean',
        ];
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function familyUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'balita_user');
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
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
