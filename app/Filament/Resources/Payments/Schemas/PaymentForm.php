<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use App\Models\Payment;
use App\Filament\Resources\Payments\PaymentInfo;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('admin_payment_stage')
                    ->label('Jenis Pembayaran')
                    ->state(fn (?Payment $record): string =>
                        $record ? PaymentInfo::stage($record) : '-'
                    )
                    ->badge()
                    ->color(fn (?Payment $record): string =>
                        $record
                            ? PaymentInfo::stageColor($record)
                            : 'gray'
                    ),

                TextEntry::make('admin_bill_status')
                    ->label('Status Tagihan')
                    ->state(fn (?Payment $record): string =>
                        $record ? PaymentInfo::billStatus($record) : '-'
                    )
                    ->badge()
                    ->color(fn (?Payment $record): string =>
                        $record
                            ? PaymentInfo::billColor($record)
                            : 'gray'
                    ),

                TextEntry::make('admin_monthly_price')
                    ->label('Harga Sewa Bulanan')
                    ->state(fn (?Payment $record): string =>
                        $record?->booking
                            ? PaymentInfo::rupiah(
                                $record->booking->monthlyRent()
                            )
                            : '-'
                    ),

                TextEntry::make('admin_remaining_balance')
                    ->label('Sisa Tagihan')
                    ->state(fn (?Payment $record): string =>
                        $record ? PaymentInfo::balance($record) : '-'
                    ),

                TextEntry::make('admin_deadline')
                    ->label('Batas Pelunasan')
                    ->state(fn (?Payment $record): string =>
                        $record ? PaymentInfo::deadline($record) : '-'
                    ),

                TextEntry::make('admin_room_number')
                    ->label('Nomor Kamar')
                    ->state(fn (?Payment $record): string =>
                        'Kamar ' . ($record?->booking?->room?->room_number ?? '-')
                    ),

                Select::make('booking_id')
                    ->label('Pemesanan')
                    ->relationship('booking', 'id')
                    ->disabledOn('edit')
                    ->required(),

                TextEntry::make('admin_payment_amount')
                    ->label('Jumlah Pembayaran')
                    ->state(fn (?Payment $record): string =>
                        $record
                            ? PaymentInfo::rupiah($record->amount)
                            : '-'
                    )
                    ->weight('bold')
                    ->color('success'),

                Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'bank_transfer' => 'Transfer Bank',
                        'qris' => 'QRIS',
                        'cod' => 'COD / Bayar di Tempat',
                    ])
                    ->disabledOn('edit')
                    ->required(),

                TextInput::make('sender_name')
                    ->label('Nama Pengirim')
                    ->disabledOn('edit'),

                TextInput::make('sender_bank')
                    ->label('Bank / Aplikasi Pengirim')
                    ->disabledOn('edit'),

                FileUpload::make('payment_proof')
                    ->label('Bukti Pembayaran')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->disabledOn('edit'),

                DateTimePicker::make('payment_date')
                    ->label('Tanggal Pembayaran (WITA)')
                    ->timezone('Asia/Makassar')
                    ->displayFormat('d/m/Y H:i')
                    ->native(false)
                    ->disabledOn('edit'),

                Select::make('status')
                    ->label('Status Pembayaran')
                    ->disabled(fn (?Payment $record): bool =>
                        $record !== null
                        && $record->status !== 'pending'
                    )
                    ->helperText(fn (?Payment $record): string =>
                        $record?->status === 'verified'
                            ? 'Pembayaran sudah diverifikasi dan status dikunci.'
                            : ($record?->status === 'rejected'
                                ? 'Menunggu pengguna mengirim ulang bukti.'
                                : 'Periksa nominal dan bukti pembayaran sebelum verifikasi.')
                    )
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Terverifikasi',
                        'rejected' => 'Ditolak',
                    ])
                    ->required(),

                Textarea::make('note')
                    ->label('Catatan Admin')
                    ->required(fn ($get): bool =>
                        $get('status') === 'rejected'
                    )
                    ->placeholder('Masukkan catatan verifikasi atau alasan penolakan')
                    ->helperText('Catatan ini dapat dilihat oleh penghuni.')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
