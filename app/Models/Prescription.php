<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    use HasFactory;

    protected $primaryKey = 'prescription_id';

    public $timestamps = false;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'prescription_date',
        'status',
        'notification_read',
    ];

    protected function casts(): array
    {
        return [
            'prescription_date' => 'date',
        ];
    }

    public function getPortalCodeAttribute(): string
    {
        return 'PRX-'.str_pad((string) $this->prescription_id, 3, '0', STR_PAD_LEFT);
    }

    public function details(): HasMany
    {
        return $this->hasMany(PrescriptionDetail::class, 'prescription_id', 'prescription_id');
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
