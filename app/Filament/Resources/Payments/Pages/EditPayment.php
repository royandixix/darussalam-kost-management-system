<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Services\BookingLifecycleService;
use Filament\Resources\Pages\EditRecord;
use Throwable;

class EditPayment extends EditRecord
{
    protected static string $resource = PaymentResource::class;

    private ?string $oldStatus = null;

    public function getTitle(): string
    {
        return 'Verifikasi Pembayaran';
    }

    protected function beforeSave(): void
    {
        $this->oldStatus = $this->record->status;
    }

    protected function afterSave(): void
    {
        if ($this->oldStatus === $this->record->status) {
            return;
        }

        try {
            app(BookingLifecycleService::class)->synchronizePayment(
                $this->record,
                notifyUser: $this->oldStatus !== $this->record->status,
            );
        } catch (Throwable $exception) {
            $this->record->updateQuietly([
                'status' => $this->oldStatus,
            ]);

            throw $exception;
        }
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
