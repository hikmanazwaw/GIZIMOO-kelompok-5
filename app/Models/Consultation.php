<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    public const VISITOR_SESSION_KEY = 'visitor_consultation_ids';

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_DECLINED = 'declined';

    protected $fillable = [
        'family_user_id',
        'family_name',
        'family_contact',
        'bidan_id',
        'consultation_category_id',
        'balita_id',
        'balita_name',
        'ibu_hamil_id',
        'ibu_hamil_name',
        'topic',
        'description',
        'method',
        'status',
    ];

    public function familyUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'family_user_id');
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(Bidan::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ConsultationCategory::class, 'consultation_category_id');
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function ibuHamil(): BelongsTo
    {
        return $this->belongsTo(IbuHamil::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ConsultationMessage::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ConsultationSchedule::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Konfirmasi',
            self::STATUS_ACCEPTED => 'Disetujui',
            self::STATUS_SCHEDULED => 'Disetujui',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_DECLINED => 'Ditolak',
            default => 'Tidak diketahui',
        });
    }

    protected function statusBadgeClass(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            self::STATUS_ACCEPTED, self::STATUS_SCHEDULED, self::STATUS_COMPLETED => 'text-bg-success',
            self::STATUS_PENDING => 'text-bg-primary',
            self::STATUS_DECLINED => 'text-bg-secondary',
            default => 'text-bg-secondary',
        });
    }
}
