<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'posyandu_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function bidan(): HasOne
    {
        return $this->hasOne(Bidan::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'family_user_id');
    }

    public function balitas(): BelongsToMany
    {
        return $this->belongsToMany(Balita::class, 'balita_user');
    }

    public function ibuHamils(): BelongsToMany
    {
        return $this->belongsToMany(IbuHamil::class, 'ibu_hamil_user');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin->value;
    }

    public function isKader(): bool
    {
        return $this->role === UserRole::Kader->value;
    }

    public function isKeluarga(): bool
    {
        return $this->role === UserRole::Keluarga->value;
    }

    public function isBidan(): bool
    {
        return $this->role === UserRole::Bidan->value;
    }

    public function canViewBalita(Balita $balita): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isKader()) {
            return $this->posyandu_id !== null && $this->posyandu_id === $balita->posyandu_id;
        }

        return $this->isKeluarga() && $this->balitas()->whereKey($balita->getKey())->exists();
    }

    public function canManageBalita(?Balita $balita = null): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isKader()
            && $this->posyandu_id !== null
            && ($balita === null || $this->posyandu_id === $balita->posyandu_id);
    }

    public function canViewIbuHamil(IbuHamil $ibuHamil): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isKader()) {
            return $this->posyandu_id !== null && $this->posyandu_id === $ibuHamil->posyandu_id;
        }

        return $this->isKeluarga() && $this->ibuHamils()->whereKey($ibuHamil->getKey())->exists();
    }

    public function canManageIbuHamil(?IbuHamil $ibuHamil = null): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isKader()
            && $this->posyandu_id !== null
            && ($ibuHamil === null || $this->posyandu_id === $ibuHamil->posyandu_id);
    }
}
