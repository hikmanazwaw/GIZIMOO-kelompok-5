<?php

namespace App\Models;

use Database\Factories\BidanFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidan extends Model
{
    /** @use HasFactory<BidanFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama_bidan',
        'nomor_str',
        'nomor_sipb',
        'no_telepon',
        'email',
        'tempat_praktik',
        'alamat',
        'jadwal_praktik',
        'status_aktif',
        'foto',
        'catatan',
    ];

    protected function whatsappLink(): Attribute
    {
        return Attribute::get(function (): ?string {
            $phoneNumber = preg_replace('/\D+/', '', (string) $this->no_telepon);

            if ($phoneNumber === null || $phoneNumber === '') {
                return null;
            }

            if (str_starts_with($phoneNumber, '0')) {
                $phoneNumber = '62'.substr($phoneNumber, 1);
            }

            return 'https://wa.me/'.$phoneNumber;
        });
    }

    protected function statusBadgeClass(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status_aktif) {
            'Aktif' => 'bg-success',
            'Cuti' => 'bg-warning text-dark',
            default => 'bg-secondary',
        });
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', 'Aktif');
    }
}
