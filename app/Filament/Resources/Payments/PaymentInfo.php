<?php

namespace App\Filament\Resources\Payments;

use App\Models\Payment;

class PaymentInfo
{
    public static function rupiah($amount): string
    {
        return 'Rp ' . number_format(
            (float) $amount,
            0,
            ',',
            '.'
        );
    }

    public static function stage(Payment $record): string
    {
        return $record->stageLabel();
    }

    public static function stageColor(Payment $record): string
    {
        if ($record->isDownPayment()) {
            return 'warning';
        }

        if ($record->isSettlement()) {
            return 'info';
        }

        return 'success';
    }

    public static function balance(Payment $record): string
    {
        $booking = $record->booking;

        if (!$booking) {
            return '-';
        }

        $first = $booking->firstPayment;

        if (!$first) {
            return '-';
        }

        if (!$first->is_dp) {
            return $first->status === 'verified'
                ? self::rupiah(0)
                : self::rupiah($first->amount);
        }

        return self::rupiah(
            $booking->remainingBalance()
        );
    }

    public static function deadline(Payment $record): string
    {
        $first = $record->booking?->firstPayment;

        if (
            !$first
            || !$first->is_dp
            || !$first->balance_due_at
        ) {
            return '-';
        }

        return $first->balance_due_at
            ->copy()
            ->timezone('Asia/Makassar')
            ->format('d/m/Y H:i') . ' WITA';
    }

    public static function billStatus(Payment $record): string
    {
        $booking = $record->booking;

        if (!$booking) {
            return '-';
        }

        $first = $booking->firstPayment;
        $second = $booking->settlementPayment;

        if (!$first) {
            return '-';
        }

        if ($booking->status === 'rejected') {
            return 'Pemesanan Ditolak';
        }

        if ($first->status === 'rejected') {
            return 'Pembayaran Ditolak';
        }

        if ($first->status === 'pending') {
            return 'Menunggu Verifikasi';
        }

        if (!$first->is_dp) {
            return 'Lunas';
        }

        if ($second?->status === 'verified') {
            return 'Lunas';
        }

        if ($second?->status === 'pending') {
            return 'Menunggu Verifikasi Pelunasan';
        }

        if (
            $first->balance_due_at
            && now()->gte($first->balance_due_at)
        ) {
            return 'Kedaluwarsa';
        }

        if ($second?->status === 'rejected') {
            return 'Pelunasan Ditolak';
        }

        return 'Menunggu Pelunasan';
    }

    public static function billColor(Payment $record): string
    {
        return match (self::billStatus($record)) {
            'Lunas' => 'success',

            'Kedaluwarsa',
            'Pembayaran Ditolak',
            'Pemesanan Ditolak',
            'Pelunasan Ditolak' => 'danger',

            'Menunggu Verifikasi Pelunasan' => 'info',

            'Menunggu Pelunasan',
            'Menunggu Verifikasi' => 'warning',

            default => 'gray',
        };
    }
}
