<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImmunizationSchedule extends Model
{
    protected $fillable = [
        'immunization_type_id',
        'dose',
        'record_name',
        'record_type',
        'age_value',
        'age_unit',
        'sort_order',
        'region',
        'condition_note',
        'guideline_version',
        'source_title',
        'source_url',
        'source_checked_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'age_value' => 'integer',
            'sort_order' => 'integer',
            'source_checked_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function immunizationType(): BelongsTo
    {
        return $this->belongsTo(ImmunizationType::class);
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }
}
