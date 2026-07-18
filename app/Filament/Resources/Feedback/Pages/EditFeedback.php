<?php

namespace App\Filament\Resources\Feedback\Pages;

use App\Filament\Resources\Feedback\FeedbackResource;
use Filament\Resources\Pages\EditRecord;

class EditFeedback extends EditRecord
{
    protected static string $resource = FeedbackResource::class;

    public function getTitle(): string
    {
        return 'Kelola Publikasi Feedback';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Status publikasi feedback berhasil diperbarui';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
