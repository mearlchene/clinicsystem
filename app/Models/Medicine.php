<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $primaryKey = 'medicine_id';

    public $timestamps = false;

    protected $fillable = [
        'medicine_name',
        'category',
        'price',
        'stock_qty',
        'expiry_date',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'expiry_date' => 'date',
        ];
    }

    public function getPortalCodeAttribute(): string
    {
        return 'M-'.str_pad((string) $this->medicine_id, 3, '0', STR_PAD_LEFT);
    }

    public function prescriptionDetails(): HasMany
    {
        return $this->hasMany(PrescriptionDetail::class, 'medicine_id', 'medicine_id');
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class, 'medicine_id', 'medicine_id');
    }
}
