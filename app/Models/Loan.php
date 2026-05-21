<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    /** @use HasFactory<\Database\Factories\LoanFactory> */
    use HasFactory;

    protected $fillable = [
        'member_id',
        'loan_code',
        'amount',
        'interest_rate',
        'tenor_months',
        'installment_amount',
        'total_repayment',
        'status',
        'approved_at',
        'approved_by',
        'purpose',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'installment_amount' => 'decimal:2',
            'total_repayment' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(LoanInstallment::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function getPaidAmountAttribute(): float
    {
        return $this->installments()->sum('paid_amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return $this->total_repayment - $this->paid_amount;
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_repayment <= 0) {
            return 0;
        }

        return min(100, ($this->paid_amount / $this->total_repayment) * 100);
    }
}
