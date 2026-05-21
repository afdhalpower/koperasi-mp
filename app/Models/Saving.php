<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Saving extends Model
{
    /** @use HasFactory<\Database\Factories\SavingFactory> */
    use HasFactory;

    protected $fillable = [
        'member_id',
        'type',
        'amount',
        'date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopePokok($query)
    {
        return $query->where('type', 'pokok');
    }

    public function scopeWajib($query)
    {
        return $query->where('type', 'wajib');
    }

    public function scopeSukarela($query)
    {
        return $query->where('type', 'sukarela');
    }
}
