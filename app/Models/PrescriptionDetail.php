<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'presc_detail_id';

    public $timestamps = false;

    protected $fillable = [
        'prescription_id',
        'medicine_id',
        'quantity',
        'instructions',
    ];

    public function getPortalCodeAttribute(): string
    {
        return 'PD-'.str_pad((string) $this->presc_detail_id, 3, '0', STR_PAD_LEFT);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id');
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id', 'prescription_id');
    }
}
