<?php

namespace App\Filament\Resources\Rooms\Tables;

use App\Filament\Support\ReportExportActions;
use App\Models\Room;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withExists('activeBookings'))
            ->defaultSort('room_number', 'asc')
            ->columns([
                TextColumn::make('no')
                    ->label('No')
                    ->rowIndex(),

                TextColumn::make('room_number')
                    ->label('Nomor Kamar')
                    ->searchable(),

                TextColumn::make('price')
                    ->label('Harga Sewa')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('size')
                    ->label('Ukuran (m²)')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('facilities')
                    ->label('Fasilitas Kamar')
                    ->wrap()
                    ->searchable()
                    ->placeholder('Belum tersedia')
                    ->toggleable(),

                ImageColumn::make('photo')
                    ->label('Foto Kamar')
                    ->disk('public')
                    ->size(60),

                TextColumn::make('status')
                    ->label('Status Kamar')
                    ->state(fn (Room $record): string => $record->status === 'available' && $record->active_bookings_exists
                        ? 'reserved'
                        : $record->status)
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'occupied' => 'danger',
                        'maintenance' => 'warning',
                        'reserved' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'available' => 'Tersedia',
                        'reserved' => 'Sedang Dipesan',
                        'occupied' => 'Terisi',
                        'maintenance' => 'Perbaikan',
                        default => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Tanggal Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions(ReportExportActions::make('rooms', includePdf: false))
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih')
                        ->modalHeading('Hapus Data Kamar')
                        ->modalDescription('Apakah Anda yakin ingin menghapus data kamar yang dipilih?')
                        ->modalSubmitActionLabel('Ya, Hapus'),
                ]),
            ]);
    }
}
