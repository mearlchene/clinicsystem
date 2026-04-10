<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $primaryKey = 'patient_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'blood_type',
        'gender',
        'birth_date',
        'civil_status',
        'allergies',
        'existing_conditions',
        'height',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }

    public function getPortalCodeAttribute(): string
    {
        return 'P-'.str_pad((string) $this->patient_id, 3, '0', STR_PAD_LEFT);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'patient_id', 'patient_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'patient_id', 'patient_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'patient_id', 'patient_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
