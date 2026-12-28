<?php

namespace App\Filament\Resources\KostGalleries\Pages;

use App\Filament\Resources\KostGalleries\KostGalleryResource;
use App\Models\KostGallery;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\DB;

class ManageKostGalleries extends ManageRecords
{
    protected static string $resource = KostGalleryResource::class;

    public function getSubheading(): ?string
    {
        return 'Kelola foto bangunan, fasilitas, dan lingkungan Darussalam Kost.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('uploadMany')
                ->label('Upload Banyak Foto')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->modalHeading('Upload Beberapa Foto')
                ->modalSubmitActionLabel('Simpan Foto')
                ->schema([
                    FileUpload::make('photos')
                        ->label('Pilih Foto')
                        ->disk('public')
                        ->directory('kost-gallery')
                        ->visibility('public')
                        ->preventFilePathTampering()
                        ->multiple()
                        ->reorderable()
                        ->image()
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxFiles(10)
                        ->maxSize(5120)
                        ->required()
                        ->helperText(
                            'Maksimal 10 foto. Setiap foto maksimal 5 MB. Foto baru disimpan sebagai nonaktif.'
                        ),
                ])
                ->action(function (array $data): void {
                    abort_unless(KostGalleryResource::canAccess(), 403);

                    DB::transaction(function () use ($data) {
                        $order = KostGallery::max('sort_order') ?? 0;

                        foreach ($data['photos'] as $file) {
                            $order++;

                            KostGallery::create([
                                'file' => $file,
                                'title' => 'Foto Darussalam Kost ' . $order,
                                'description' => null,
                                'sort_order' => $order,
                                'is_active' => false,
                            ]);
                        }
                    });

                    Notification::make()
                        ->title('Foto berhasil ditambahkan')
                        ->body('Edit judul dan aktifkan foto untuk menampilkannya.')
                        ->success()
                        ->send();
                }),

            CreateAction::make()
                ->label('Tambah Foto')
                ->icon('heroicon-o-plus')
                ->modalHeading('Tambah Foto Galeri')
                ->modalSubmitActionLabel('Simpan Foto')
                ->successNotificationTitle(
                    'Foto galeri berhasil ditambahkan'
                ),
        ];
    }
}
