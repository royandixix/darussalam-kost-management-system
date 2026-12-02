<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('room_number')
                    ->label('Nomor Kamar')
                    ->required(),

                TextInput::make('price')
                    ->label('Harga Sewa per Bulan')
                    ->prefix('Rp')
                    ->placeholder('800000')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(9999999999)
                    ->step(1)
                    ->required(),

                TextInput::make('capacity')
                    ->label('Kapasitas Penghuni')
                    ->numeric()
                    ->default(1)
                    ->required(),

                TextInput::make('size')
                    ->label('Ukuran Kamar (m²)')
                    ->numeric(),

                Textarea::make('facilities')
                    ->label('Fasilitas')
                    ->columnSpanFull(),

                FileUpload::make('photo')
                    ->label('Foto Kamar')
                    ->image()
                    ->disk('public')
                    ->directory('rooms')
                    ->visibility('public')
                    ->imagePreviewHeight('120')
                    ->maxSize(2048),

                Select::make('status')
                    ->label('Status Kamar')
                    ->options([
                        'available' => 'Tersedia',
                        'occupied' => 'Terisi',
                        'maintenance' => 'Perbaikan',
                    ])
                    ->default('available')
                    ->required(),
            ]);
    }
}