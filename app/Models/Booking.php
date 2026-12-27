<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'duration_month',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'total_price' => 'decimal:2',
            'duration_month' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)
            ->latestOfMany();
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payment::class)
            ->orderBy('installment');
    }

    public function firstPayment(): HasOne
    {
        return $this->hasOne(Payment::class)
            ->where('installment', 1);
    }

    public function settlementPayment(): HasOne
    {
        return $this->hasOne(Payment::class)
            ->where('installment', 2);
    }

    public function monthlyRent(): float
    {
        return round(
            (float) $this->total_price
            / max(1, (int) $this->duration_month),
            2
        );
    }

    public function downPaymentAmount(): float
    {
        return ceil($this->monthlyRent() / 2);
    }

    public function remainingBalance(): float
    {
        $first = $this->firstPayment;

        if (!$first || !$first->is_dp) {
            return 0;
        }

        if ($this->settlementPayment?->status === 'verified') {
            return 0;
        }

        if ($first->status !== 'verified') {
            return $this->monthlyRent();
        }

        return max(
            0,
            round(
                $this->monthlyRent() - (float) $first->amount,
                2
            )
        );
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class);
    }
}
