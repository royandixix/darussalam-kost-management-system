<?php

namespace App\Filament\Teknisi\Resources\MaintenanceReports\Pages;

use App\Filament\Teknisi\Resources\MaintenanceReports\MaintenanceReportResource;
use App\Models\MaintenanceUpdate;
use App\Services\SystemNotificationService;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMaintenanceReport extends EditRecord
{
    protected static string $resource = MaintenanceReportResource::class;

    private ?string $oldStatus = null;

    private string $technicianNote = '';

    public function getTitle(): string
    {
        return 'Update Tugas Perbaikan';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Status tugas berhasil diperbarui';
    }

    /**
     * Memeriksa hak teknisi sebelum data disimpan.
     */
    protected function beforeSave(): void
    {
        abort_if($this->record->status === 'rejected', 403, 'Laporan ini ditolak oleh admin.');

        $technicianId = (int) Auth::id();
        $assignedTechnicianId = $this->record->assigned_technician_id;

        /*
         * Teknisi boleh membuka dan mengambil laporan
         * yang belum memiliki teknisi.
         *
         * Jika laporan sudah diberikan kepada teknisi lain,
         * akses tetap ditolak.
         */
        if (
            $assignedTechnicianId !== null &&
            (int) $assignedTechnicianId !== $technicianId
        ) {
            abort(
                403,
                'Laporan ini sudah ditugaskan kepada teknisi lain.'
            );
        }

        $this->oldStatus = (string) $this->record->getOriginal('status');

        $this->technicianNote = trim(
            (string) ($this->data['technician_note'] ?? '')
        );
    }

    /**
     * Menambahkan teknisi yang sedang login apabila
     * laporan belum mempunyai teknisi.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record->assigned_technician_id === null) {
            $data['assigned_technician_id'] = Auth::id();
        }

        return $data;
    }

    /**
     * Menyimpan riwayat update dan mengirim notifikasi.
     */
    protected function afterSave(): void
    {
        $newStatus = (string) $this->record->status;
        $statusChanged = $this->oldStatus !== $newStatus;
        $note = $this->technicianNote;

        /*
         * Tidak membuat riwayat kosong apabila status
         * dan catatan tidak berubah.
         */
        if (! $statusChanged && $note === '') {
            return;
        }

        MaintenanceUpdate::query()->create([
            'maintenance_report_id' => $this->record->id,
            'technician_id' => Auth::id(),
            'note' => $note !== ''
                ? $note
                : 'Status perbaikan diperbarui menjadi '
                    . $this->statusLabel($newStatus)
                    . '.',
            'status' => $newStatus,
        ]);

        $this->record->loadMissing([
            'user',
            'room',
        ]);

        if ($this->record->user !== null) {
            app(SystemNotificationService::class)->user(
                $this->record->user,
                'Perkembangan perbaikan kamar',
                $this->notificationMessage($newStatus, $note),
                route('user.maintenance.index'),
                $newStatus === 'completed'
                    ? 'success'
                    : 'info',
            );
        }
    }

    /**
     * Setelah berhasil disimpan, kembali ke daftar tugas.
     */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    private function notificationMessage(
        string $status,
        string $note
    ): string {
        $message = 'Laporan "'
            . $this->record->title
            . '" berstatus '
            . $this->statusLabel($status)
            . '.';

        if ($note !== '') {
            $message .= ' Catatan teknisi: ' . $note;
        }

        return $message;
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
            default => $status,
        };
    }
}