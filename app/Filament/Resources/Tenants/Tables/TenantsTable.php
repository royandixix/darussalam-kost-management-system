<?php

namespace App\Filament\Resources\Tenants\Tables;

use App\Filament\Support\ReportExportActions;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->columns([
                TextColumn::make('no')->label('No')->rowIndex(),
                TextColumn::make('booking_id')->label('Kode Booking')->prefix('#')->placeholder('-')->sortable(),
                TextColumn::make('name')->label('Nama Penghuni')->searchable()->sortable(),
                TextColumn::make('phone')->label('Nomor Telepon')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('room.room_number')->label('Nomor Kamar')->searchable()->sortable(),
                TextColumn::make('check_in_date')->label('Tanggal Masuk')->date('d M Y')->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'active' ? 'Aktif' : 'Tidak Aktif'),
                TextColumn::make('created_at')->label('Tanggal Dibuat')->dateTime('d M Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'active' => 'Aktif',
                    'inactive' => 'Tidak Aktif',
                ]),
            ])
            ->headerActions(ReportExportActions::make('tenants'))
            ->recordActions([])
            ->defaultSort('created_at', 'desc');
    }
}
