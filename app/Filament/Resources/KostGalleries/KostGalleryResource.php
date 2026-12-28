<?php

namespace App\Filament\Resources\KostGalleries;

use App\Filament\Resources\KostGalleries\Pages\ManageKostGalleries;
use App\Models\KostGallery;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class KostGalleryResource extends Resource
{
    protected static ?string $model = KostGallery::class;

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Galeri Kos';

    protected static ?string $modelLabel = 'Foto Galeri';

    protected static ?string $pluralModelLabel = 'Galeri Kos';

    protected static ?string $slug = 'galeri-kos';

    protected static ?int $navigationSort = 10;

    public static function canAccess(): bool
    {
        return auth('admin')->user()?->role === 'admin';
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) KostGallery::count();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([

            FileUpload::make('file')
                ->label('Foto Galeri')
                ->disk('public')
                ->directory('kost-gallery')
                ->visibility('public')
                ->preventFilePathTampering()
                ->image()
                ->acceptedFileTypes([
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                ])
                ->maxSize(5120)
                ->imagePreviewHeight('260')
                ->openable()
                ->downloadable()
                ->required()
                ->helperText(
                    'Unggah foto asli kos. JPG, PNG atau WEBP maksimal 5 MB.'
                )
                ->columnSpanFull(),

            TextInput::make('title')
                ->label('Judul Foto')
                ->placeholder('Contoh: Tampak Depan Kos')
                ->required()
                ->maxLength(100)
                ->columnSpanFull(),

            Textarea::make('description')
                ->label('Deskripsi Foto')
                ->placeholder('Tuliskan keterangan singkat foto.')
                ->rows(3)
                ->maxLength(300)
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Urutan Tampilan')
                ->numeric()
                ->rules(['integer'])
                ->minValue(1)
                ->maxValue(999999)
                ->default(
                    fn () => (KostGallery::max('sort_order') ?? 0) + 1
                )
                ->required(),

            Toggle::make('is_active')
                ->label('Tampilkan di Homepage')
                ->helperText(
                    'Nonaktifkan untuk menyembunyikan foto.'
                )
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                ImageColumn::make('file')
                    ->label('Foto')
                    ->disk('public')
                    ->visibility('public')
                    ->imageHeight(75)
                    ->url(
                        fn (KostGallery $record) => $record->photoUrl()
                    )
                    ->openUrlInNewTab(),

                TextColumn::make('title')
                    ->label('Informasi Foto')
                    ->description(
                        fn (KostGallery $record) =>
                            \Illuminate\Support\Str::limit(
                                $record->description ?? '',
                                75
                            )
                    )
                    ->weight('medium')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->timezone('Asia/Makassar')
                    ->sortable()
                    ->toggleable(),
            ])

            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Foto')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])

            ->defaultSort('sort_order')
            ->reorderable('sort_order')

            ->recordActions([

                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Foto Galeri')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->successNotificationTitle(
                        'Foto galeri berhasil diperbarui'
                    ),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Foto Galeri')
                    ->modalDescription(
                        'Foto akan dihapus dari daftar galeri dan homepage. Berkas asli tetap tersimpan.'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->successNotificationTitle(
                        'Foto berhasil dihapus dari galeri'
                    ),
            ])

            ->emptyStateHeading('Belum ada foto galeri')
            ->emptyStateDescription(
                'Tambahkan foto untuk ditampilkan di homepage.'
            )
            ->emptyStateIcon('heroicon-o-photo');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageKostGalleries::route('/'),
        ];
    }
}
