<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Services\BookingLifecycleService;
use Filament\Resources\Pages\EditRecord;
use Throwable;

class EditPayment extends EditRecord
{
    protected static string $resource = PaymentResource::class;

    protected ?bool $hasDatabaseTransactions = true;

    #[\Livewire\Attributes\Locked]
    public string $paymentSnapshot = '';

    private function snapshot(\App\Models\Payment $payment): string
    {
        return hash('sha256', json_encode([
            $payment->id,
            $payment->booking_id,
            $payment->status,
            $payment->amount,
            $payment->payment_proof,
            $payment->payment_date?->timestamp,
            $payment->note,
            $payment->updated_at?->timestamp,
        ], JSON_THROW_ON_ERROR));
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $this->paymentSnapshot = $this->snapshot(
            $this->getRecord()
        );

        return $data;
    }

    public function getTitle(): string
    {
        return $this->getRecord()->status === 'pending'
            ? 'Verifikasi Pembayaran'
            : 'Detail Pembayaran';
    }

    protected function handleRecordUpdate(
        \Illuminate\Database\Eloquent\Model $record,
        array $data
    ): \Illuminate\Database\Eloquent\Model {

        $booking = \App\Models\Booking::query()
            ->lockForUpdate()
            ->findOrFail($record->booking_id);

        $payment = \App\Models\Payment::query()
            ->where('booking_id', $booking->id)
            ->lockForUpdate()
            ->findOrFail($record->id);

        if (!hash_equals(
            $this->paymentSnapshot,
            $this->snapshot($payment)
        )) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.status' => 'Data pembayaran telah berubah. Muat ulang halaman.',
            ]);
        }

        $newStatus = $data['status'] ?? $payment->status;

        if (
            $payment->status !== 'pending'
            && $newStatus !== $payment->status
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.status' => 'Pembayaran sudah diproses sebelumnya.',
            ]);
        }

        if (!in_array(
            $newStatus,
            ['pending', 'verified', 'rejected'],
            true
        )) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.status' => 'Status pembayaran tidak valid.',
            ]);
        }

        $changed = $newStatus !== $payment->status;

        if ($changed && $booking->status !== 'pending') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.status' => 'Pemesanan tidak lagi menunggu pembayaran.',
            ]);
        }

        if (
            $changed
            && $newStatus === 'verified'
            && $payment->payment_method !== 'cod'
            && (
                !$payment->payment_proof
                || !\Illuminate\Support\Facades\Storage::disk('public')
                    ->exists($payment->payment_proof)
            )
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.status' => 'File bukti pembayaran tidak ditemukan.',
            ]);
        }

        if (
            $newStatus === 'rejected'
            && blank($data['note'] ?? null)
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'data.note' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        $payment->update([
            'status' => $newStatus,
            'note' => $data['note'] ?? null,
        ]);

        if ($changed) {
            app(BookingLifecycleService::class)
                ->synchronizePayment(
                    $payment,
                    notifyUser: true
                );
        }

        $record->refresh();

        $this->paymentSnapshot = $this->snapshot($record);

        return $record;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Pembayaran berhasil diperbarui';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
