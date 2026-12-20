<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    use HasFactory;

    public const SIMULATION_CODE = 'SIM-GIZIMOO-01';

    protected $fillable = ['name', 'code', 'address'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function balitas(): HasMany
    {
        return $this->hasMany(Balita::class);
    }

    public function ibuHamils(): HasMany
    {
        return $this->hasMany(IbuHamil::class);
    }
}
