<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendPaymentReminders extends Command
{
    protected $signature = 'payments:remind
        {--preview : Simulasi tanpa mengirim notifikasi}';

    protected $description =
        'Pengingat pelunasan DP dalam 24 jam terakhir';

    public function handle(): int
    {
        $preview = (bool) $this->option('preview');

        $ids = Payment::query()
            ->where('is_dp', true)
            ->where('installment', 1)
            ->where('status', 'verified')
            ->whereNotNull('balance_due_at')
            ->whereNull('reminded_at')
            ->where('balance_due_at', '>', now())
            ->where('balance_due_at', '<=', now()->addHours(24))
            ->whereHas('booking', function ($query) {
                $query->where('status', 'pending');
            })
            ->pluck('booking_id');

        $processed = 0;
        $failed = 0;

        foreach ($ids as $bookingId) {
            try {
                $result = DB::transaction(function () use (
                    $bookingId,
                    $preview
                ) {
                    $booking = Booking::query()
                        ->with(['user', 'room'])
                        ->whereKey($bookingId)
                        ->where('status', 'pending')
                        ->lockForUpdate()
                        ->first();

                    if (!$booking || !$booking->user || !$booking->room) {
                        return false;
                    }

                    $payments = Payment::query()
                        ->where('booking_id', $booking->id)
                        ->orderBy('installment')
                        ->lockForUpdate()
                        ->get();

                    $dp = $payments->firstWhere('installment', 1);

                    $settlement = $payments->firstWhere(
                        'installment',
                        2
                    );

                    if (
                        !$dp
                        || !$dp->isDownPayment()
                        || $dp->status !== 'verified'
                        || $dp->reminded_at
                        || !$dp->balance_due_at
                        || now()->gte($dp->balance_due_at)
                        || $dp->balance_due_at->gt(now()->addHours(24))
                    ) {
                        return false;
                    }

                    if (
                        $settlement
                        && in_array(
                            $settlement->status,
                            ['pending', 'verified'],
                            true
                        )
                    ) {
                        return false;
                    }

                    $remaining = round(
                        $booking->monthlyRent() - (float) $dp->amount,
                        2
                    );

                    if ($remaining <= 0) {
                        return false;
                    }

                    $amount = 'Rp' . number_format(
                        $remaining,
                        0,
                        ',',
                        '.'
                    );

                    $deadline = $dp->balance_due_at
                        ->copy()
                        ->timezone('Asia/Makassar')
                        ->locale('id')
                        ->translatedFormat('d F Y H:i');

                    $room = $booking->room->room_number;

                    $title = 'Pengingat Pelunasan Kamar ' . $room;

                    $body = 'Sisa pembayaran Anda sebesar '
                        . $amount
                        . '. Segera lakukan pelunasan sebelum '
                        . $deadline
                        . ' WITA untuk menyelesaikan pemesanan kamar Anda.';

                    if ($preview) {
                        $this->line($title);
                        $this->line($body);

                        return true;
                    }

                    $url = route('user.payments.index', [], false);

                    $notification = Notification::make()
                        ->title($title)
                        ->body($body)
                        ->warning()
                        ->viewData([
                            'url' => $url,
                        ])
                        ->actions([
                            Action::make('open')
                                ->label('Lunasi Sekarang')
                                ->button()
                                ->url($url)
                                ->markAsRead(),
                        ])
                        ->toDatabase();

                    $booking->user->notifyNow($notification);

                    $dp->forceFill([
                        'reminded_at' => now(),
                    ])->saveQuietly();

                    return true;

                }, 3);

                if ($result) {
                    $processed++;
                }

            } catch (\Throwable $exception) {
                $failed++;

                report($exception);

                $this->error(
                    'Gagal memproses booking #' . $bookingId
                );
            }
        }

        $this->info(
            $preview
                ? "Simulasi selesai. Kandidat pengingat: {$processed}"
                : "Pengingat terkirim: {$processed}"
        );

        $this->info("Gagal: {$failed}");

        return $failed > 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}
