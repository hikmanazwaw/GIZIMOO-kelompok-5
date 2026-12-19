<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaternalTetanusStatus extends Model
{
    protected $fillable = [
        'ibu_hamil_id',
        't_status',
        'verified_dose_count',
        'last_dose_date',
        'screened_at',
        'recommended_next_dose_date',
        'verification_note',
        'verified_bidan_id',
        'verified_at',
        'recorded_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'verified_dose_count' => 'integer',
            'last_dose_date' => 'date',
            'screened_at' => 'date',
            'recommended_next_dose_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function ibuHamil(): BelongsTo
    {
        return $this->belongsTo(IbuHamil::class);
    }

    public function verifiedBidan(): BelongsTo
    {
        return $this->belongsTo(Bidan::class, 'verified_bidan_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }
}
