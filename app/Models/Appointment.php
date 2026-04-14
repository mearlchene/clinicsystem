<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $primaryKey = 'appointment_id';

    public $timestamps = false;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'preferred_time',
        'appointment_type',
        'reason',
        'status',
        'notification_read',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'notification_read' => 'boolean',
        ];
    }

    public function getPortalCodeAttribute(): string
    {
        return 'APT-'.str_pad((string) $this->appointment_id, 3, '0', STR_PAD_LEFT);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
}
