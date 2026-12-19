<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationAvailabilitySlot extends Model
{
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_REQUESTED = 'requested';

    public const STATUS_BOOKED = 'booked';

    protected $fillable = [
        'bidan_id',
        'created_by_user_id',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(Bidan::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ConsultationSchedule::class, 'availability_slot_id');
    }
}
