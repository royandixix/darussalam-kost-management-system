<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Filament\Support\ReportExportActions;
use App\Models\Payment;
use App\Filament\Resources\Payments\PaymentInfo;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->modifyQueryUsing(fn ($query) => $query->with([
                'booking.firstPayment',
                'booking.settlementPayment',
                'booking.room',
                'booking.user',
            ]))
            ->columns([

                TextColumn::make('booking.room.room_number')
                    ->label('Kamar')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                TextColumn::make('booking.user.name')
                    ->label('Penghuni')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(22)
                    ->tooltip(fn (Payment $record): ?string =>
                        $record->booking?->user?->name
                    )
                    ->description(fn (Payment $record): string =>
                        'Booking #' . $record->booking_id
                    ),

                TextColumn::make('payment_stage')
                    ->label('Jenis')
                    ->state(fn (Payment $record): string =>
                        match (true) {
                            $record->isDownPayment() => 'DP 50%',
                            $record->isSettlement() => 'Pelunasan',
                            default => 'Penuh',
                        }
                    )
                    ->badge()
                    ->color(fn (Payment $record): string =>
                        PaymentInfo::stageColor($record)
                    )
                    ->tooltip(fn (Payment $record): string =>
                        PaymentInfo::stage($record)
                    ),

                TextColumn::make('amount')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state): string =>
                        PaymentInfo::rupiah($state)
                    )
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('remaining_balance')
                    ->label('Sisa Tagihan')
                    ->state(fn (Payment $record): string =>
                        PaymentInfo::balance($record)
                    )
                    ->weight('bold')
                    ->color(fn (Payment $record): string =>
                        match (PaymentInfo::billStatus($record)) {
                            'Lunas' => 'success',
                            'Kedaluwarsa' => 'danger',
                            default => 'gray',
                        }
                    ),

                TextColumn::make('billing_status')
                    ->label('Status Tagihan')
                    ->state(fn (Payment $record): string =>
                        PaymentInfo::billStatus($record)
                    )
                    ->badge()
                    ->color(fn (Payment $record): string =>
                        PaymentInfo::billColor($record)
                    )
                    ->description(function (Payment $record): ?string {

                        $status = PaymentInfo::billStatus($record);

                        if (!in_array($status, [
                            'Menunggu Pelunasan',
                            'Pelunasan Ditolak',
                            'Kedaluwarsa',
                        ], true)) {
                            return null;
                        }

                        $deadline = PaymentInfo::deadline($record);

                        return $deadline !== '-'
                            ? $deadline
                            : null;
                    })
                    ->wrap(),

                TextColumn::make('booking.id')
                    ->label('Kode Booking')
                    ->prefix('#')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'bank_transfer' => 'Transfer Bank',
                            'qris' => 'QRIS',
                            'cod' => 'COD',
                            default => '-',
                        }
                    )
                    ->color(
                        fn (?string $state): string => match ($state) {
                            'bank_transfer' => 'info',
                            'qris' => 'success',
                            'cod' => 'warning',
                            default => 'gray',
                        }
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sender_name_display')
                    ->label('Nama Pengirim')
                    ->state(fn (Payment $record): string =>
                        $record->payment_method === 'cod'
                            ? 'Bayar di Tempat'
                            : ($record->sender_name ?: '-')
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_deadline')
                    ->label('Batas Pelunasan')
                    ->state(fn (Payment $record): string =>
                        PaymentInfo::deadline($record)
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                ImageColumn::make('payment_proof')
                    ->label('Bukti')
                    ->disk('public')
                    ->size(45)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->dateTime('d/m/Y H:i')
                    ->timezone('Asia/Makassar')
                    ->suffix(' WITA')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'pending' => 'Menunggu Verifikasi',
                            'verified' => 'Terverifikasi',
                            'rejected' => 'Ditolak',
                            default => $state,
                        }
                    )
                    ->color(
                        fn (string $state): string => match ($state) {
                            'verified' => 'success',
                            'pending' => 'warning',
                            'rejected' => 'danger',
                            default => 'gray',
                        }
                    )
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('note')
                    ->label('Catatan Admin')
                    ->limit(35)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                SelectFilter::make('payment_stage')
                    ->label('Jenis Pembayaran')
                    ->options([
                        'dp' => 'Uang Muka (DP)',
                        'settlement' => 'Pelunasan',
                        'full' => 'Pembayaran Penuh',
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value'] ?? null) {
                            'dp' => $query
                                ->where('is_dp', true)
                                ->where('installment', 1),

                            'settlement' => $query
                                ->where('installment', 2),

                            'full' => $query
                                ->where('is_dp', false)
                                ->where('installment', 1),

                            default => $query,
                        };
                    }),

                SelectFilter::make('payment_method')->options([
                    'bank_transfer' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'cod' => 'COD',
                ]),
                SelectFilter::make('status')->options([
                    'pending' => 'Menunggu Verifikasi',
                    'verified' => 'Terverifikasi',
                    'rejected' => 'Ditolak',
                ]),
            ])
            ->headerActions(ReportExportActions::make('payments'))
            ->recordActions([
                EditAction::make()
                    ->label(fn (Payment $record): string =>
                        $record->status === 'pending'
                            ? 'Verifikasi'
                            : 'Detail'
                    )
                    ->icon(fn (Payment $record): string =>
                        $record->status === 'pending'
                            ? 'heroicon-o-check-circle'
                            : 'heroicon-o-eye'
                    )
                    ->color(fn (Payment $record): string =>
                        $record->status === 'pending'
                            ? 'primary'
                            : 'gray'
                    )
                    ->button(),
            ], position: \Filament\Tables\Enums\RecordActionsPosition::BeforeColumns)
            ->recordActionsColumnLabel('Aksi')
            ->defaultSort('created_at', 'desc');
    }
}
