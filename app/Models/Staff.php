<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    use HasFactory;

    protected $primaryKey = 'staff_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'position',
    ];

    public function getPortalCodeAttribute(): string
    {
        return 'S-'.str_pad((string) $this->staff_id, 3, '0', STR_PAD_LEFT);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'staff_id', 'staff_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
