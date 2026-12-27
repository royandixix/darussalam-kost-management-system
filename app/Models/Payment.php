<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'installment',
        'is_dp',
        'booking_id',
        'amount',
        'payment_method',
        'sender_name',
        'sender_bank',
        'payment_proof',
        'payment_date',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'installment' => 'integer',
            'is_dp' => 'boolean',
            'balance_due_at' => 'datetime',
            'reminded_at' => 'datetime',
            'payment_date' => 'datetime',
        ];
    }

    public function stageLabel(): string
    {
        if ($this->installment === 2) {
            return 'Pelunasan';
        }

        return $this->is_dp
            ? 'Uang Muka (DP)'
            : 'Pembayaran Penuh';
    }

    public function isDownPayment(): bool
    {
        return $this->is_dp === true
            && $this->installment === 1;
    }

    public function isSettlement(): bool
    {
        return $this->installment === 2;
    }

    public function isBalanceOverdue(): bool
    {
        return $this->isDownPayment()
            && $this->status === 'verified'
            && $this->balance_due_at !== null
            && now()->gte($this->balance_due_at)
            && !self::query()
                ->where('booking_id', $this->booking_id)
                ->where('installment', 2)
                ->whereIn('status', ['pending', 'verified'])
                ->exists();
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
