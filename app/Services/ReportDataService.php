<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Feedback;
use App\Models\MaintenanceReport;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class ReportDataService
{
    public const TYPES = [
        'rooms',
        'bookings',
        'payments',
        'tenants',
        'maintenance',
        'feedback',
    ];

    /**
     * @return array{
     *     type: string,
     *     title: string,
     *     slug: string,
     *     records: Collection,
     *     headers: array<int, string>,
     *     rows: array<int, array<int, string>>,
     *     summary: array<string, string|int|float>
     * }
     */
    public function get(string $type, Request $request): array
    {
        if (! in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException('Jenis laporan tidak didukung.');
        }

        return match ($type) {
            'rooms' => $this->rooms($request),
            'bookings' => $this->bookings($request),
            'payments' => $this->payments($request),
            'tenants' => $this->tenants($request),
            'maintenance' => $this->maintenance($request),
            'feedback' => $this->feedback($request),
        };
    }

    private function rooms(Request $request): array
    {
        $records = Room::query()
            ->withExists('activeBookings')
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->orderBy('room_number')
            ->get();

        $displayStatus = static fn (Room $record): string => $record->status === 'available' && $record->active_bookings_exists
            ? 'reserved'
            : $record->status;

        return [
            'type' => 'rooms',
            'title' => 'Laporan Data Kamar',
            'slug' => 'laporan-kamar',
            'records' => $records,
            'headers' => [
                'No.',
                'Nomor Kamar',
                'Harga Sewa',
                'Kapasitas',
                'Ukuran',
                'Fasilitas',
                'Status',
                'Tanggal Dibuat',
            ],
            'rows' => $records->values()->map(fn (Room $record, int $index): array => [
                (string) ($index + 1),
                $record->room_number,
                $this->rupiah($record->price),
                (string) $record->capacity,
                $record->size ? $record->size . ' m²' : '-',
                $record->facilities ?: '-',
                match ($displayStatus($record)) {
                    'available' => 'Tersedia',
                    'reserved' => 'Sedang Dipesan',
                    'occupied' => 'Terisi',
                    'maintenance' => 'Perbaikan',
                    default => '-',
                },
                $record->created_at?->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'summary' => [
                'Total Kamar' => $records->count(),
                'Tersedia' => $records->filter(fn (Room $record): bool => $displayStatus($record) === 'available')->count(),
                'Sedang Dipesan' => $records->filter(fn (Room $record): bool => $displayStatus($record) === 'reserved')->count(),
                'Terisi/Perbaikan' => $records->filter(fn (Room $record): bool => in_array($displayStatus($record), ['occupied', 'maintenance'], true))->count(),
            ],
        ];
    }

    private function bookings(Request $request): array
    {
        $records = Booking::query()
            ->with(['user', 'room', 'payment'])
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->latest()
            ->get();

        return [
            'type' => 'bookings',
            'title' => 'Laporan Pemesanan Kamar',
            'slug' => 'laporan-pemesanan',
            'records' => $records,
            'headers' => [
                'No.',
                'Kode Booking',
                'Nama Penghuni',
                'Email',
                'Nomor Kamar',
                'Tanggal Masuk',
                'Durasi',
                'Total Kontrak',
                'Status Pembayaran',
                'Status Booking',
                'Tanggal Dibuat',
            ],
            'rows' => $records->values()->map(fn (Booking $record, int $index): array => [
                (string) ($index + 1),
                '#' . $record->id,
                $record->user?->name ?? '-',
                $record->user?->email ?? '-',
                $record->room?->room_number ?? '-',
                $record->check_in_date?->format('d/m/Y') ?? '-',
                $record->duration_month . ' bulan',
                $this->rupiah($record->total_price),
                $this->paymentStatus($record->payment?->status),
                $this->bookingStatus($record->status),
                $record->created_at?->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'summary' => [
                'Total Pemesanan' => $records->count(),
                'Menunggu' => $records->where('status', 'pending')->count(),
                'Disetujui' => $records->where('status', 'approved')->count(),
                'Selesai' => $records->where('status', 'completed')->count(),
            ],
        ];
    }

    private function payments(Request $request): array
    {
        $records = Payment::query()
            ->with(['booking.user', 'booking.room'])
            ->when(
                $request->filled('payment_method'),
                fn ($query) => $query->where('payment_method', $request->string('payment_method')->toString()),
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->latest()
            ->get();

        $verifiedAmount = (float) $records->where('status', 'verified')->sum('amount');

        return [
            'type' => 'payments',
            'title' => 'Laporan Pembayaran',
            'slug' => 'laporan-pembayaran',
            'records' => $records,
            'headers' => [
                'No.',
                'Kode Pembayaran',
                'Kode Booking',
                'Nama Penghuni',
                'Nomor Kamar',
                'Metode',
                'Nama Pengirim',
                'Bank/Aplikasi',
                'Jumlah',
                'Tanggal Pembayaran',
                'Status',
                'Catatan Admin',
            ],
            'rows' => $records->values()->map(fn (Payment $record, int $index): array => [
                (string) ($index + 1),
                '#' . $record->id,
                '#' . $record->booking_id,
                $record->booking?->user?->name ?? '-',
                $record->booking?->room?->room_number ?? '-',
                $this->paymentMethod($record->payment_method),
                $record->payment_method === 'cod' ? 'Bayar di tempat' : ($record->sender_name ?: '-'),
                $record->payment_method === 'cod' ? '-' : ($record->sender_bank ?: '-'),
                $this->rupiah($record->amount),
                $record->payment_date?->format('d/m/Y H:i') ?? '-',
                $this->paymentStatus($record->status),
                $record->note ?: '-',
            ])->all(),
            'summary' => [
                'Total Transaksi' => $records->count(),
                'Terverifikasi' => $records->where('status', 'verified')->count(),
                'Menunggu' => $records->where('status', 'pending')->count(),
                'Total Pendapatan' => $this->rupiah($verifiedAmount),
            ],
        ];
    }

    private function tenants(Request $request): array
    {
        $records = Tenant::query()
            ->with(['room', 'booking', 'user'])
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->latest()
            ->get();

        return [
            'type' => 'tenants',
            'title' => 'Laporan Data Penghuni',
            'slug' => 'laporan-penghuni',
            'records' => $records,
            'headers' => [
                'No.',
                'Kode Booking',
                'Nama Penghuni',
                'Nomor Telepon',
                'Email',
                'Nomor Kamar',
                'Tanggal Masuk',
                'Status',
            ],
            'rows' => $records->values()->map(fn (Tenant $record, int $index): array => [
                (string) ($index + 1),
                $record->booking_id ? '#' . $record->booking_id : '-',
                $record->name,
                $record->phone,
                $record->email ?: '-',
                $record->room?->room_number ?? '-',
                $record->check_in_date?->format('d/m/Y') ?? '-',
                $record->status === 'active' ? 'Aktif' : 'Tidak Aktif',
            ])->all(),
            'summary' => [
                'Total Penghuni' => $records->count(),
                'Penghuni Aktif' => $records->where('status', 'active')->count(),
                'Tidak Aktif' => $records->where('status', 'inactive')->count(),
                'Kamar Ditempati' => $records->where('status', 'active')->pluck('room_id')->filter()->unique()->count(),
            ],
        ];
    }

    private function maintenance(Request $request): array
    {
        $records = MaintenanceReport::query()
            ->with(['user', 'room', 'assignedTechnician'])
            ->when(
                $request->filled('priority'),
                fn ($query) => $query->where('priority', $request->string('priority')->toString()),
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->string('status')->toString()),
            )
            ->latest()
            ->get();

        return [
            'type' => 'maintenance',
            'title' => 'Laporan Maintenance',
            'slug' => 'laporan-maintenance',
            'records' => $records,
            'headers' => [
                'No.',
                'Kode Laporan',
                'Nama Penghuni',
                'Nomor Kamar',
                'Judul',
                'Deskripsi',
                'Teknisi',
                'Prioritas',
                'Status',
                'Tanggal Laporan',
                'Terakhir Diperbarui',
            ],
            'rows' => $records->values()->map(fn (MaintenanceReport $record, int $index): array => [
                (string) ($index + 1),
                '#' . $record->id,
                $record->user?->name ?? '-',
                $record->room?->room_number ?? '-',
                $record->title,
                $record->description,
                $record->assignedTechnician?->name ?? 'Belum ditugaskan',
                $this->priority($record->priority),
                $this->maintenanceStatus($record->status),
                $record->created_at?->format('d/m/Y H:i') ?? '-',
                $record->updated_at?->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'summary' => [
                'Total Laporan' => $records->count(),
                'Menunggu' => $records->where('status', 'pending')->count(),
                'Diproses' => $records->whereIn('status', ['assigned', 'in_progress'])->count(),
                'Selesai' => $records->where('status', 'completed')->count(),
            ],
        ];
    }

    private function feedback(Request $request): array
    {
        $records = Feedback::query()
            ->with(['user', 'booking.room'])
            ->when(
                $request->filled('rating'),
                fn ($query) => $query->where('rating', $request->integer('rating')),
            )
            ->when(
                $request->filled('is_published'),
                fn ($query) => $query->where('is_published', $request->boolean('is_published')),
            )
            ->latest()
            ->get();

        return [
            'type' => 'feedback',
            'title' => 'Laporan Feedback Penghuni',
            'slug' => 'laporan-feedback',
            'records' => $records,
            'headers' => [
                'No.',
                'Kode Feedback',
                'Nama Penghuni',
                'Kode Booking',
                'Nomor Kamar',
                'Rating',
                'Komentar',
                'Dipublikasikan',
                'Tanggal Dibuat',
            ],
            'rows' => $records->values()->map(fn (Feedback $record, int $index): array => [
                (string) ($index + 1),
                '#' . $record->id,
                $record->user?->name ?? '-',
                '#' . $record->booking_id,
                $record->booking?->room?->room_number ?? '-',
                $record->rating . '/5',
                $record->comment,
                $record->is_published ? 'Ya' : 'Tidak',
                $record->created_at?->format('d/m/Y H:i') ?? '-',
            ])->all(),
            'summary' => [
                'Total Feedback' => $records->count(),
                'Rata-rata Rating' => number_format((float) $records->avg('rating'), 2, ',', '.'),
                'Dipublikasikan' => $records->where('is_published', true)->count(),
                'Belum Dipublikasikan' => $records->where('is_published', false)->count(),
            ],
        ];
    }

    private function rupiah(mixed $amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }

    private function bookingStatus(?string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai',
            default => '-',
        };
    }

    private function paymentStatus(?string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default => '-',
        };
    }

    private function paymentMethod(?string $method): string
    {
        return match ($method) {
            'bank_transfer' => 'Transfer Bank',
            'qris' => 'QRIS',
            'cod' => 'COD / Bayar di Tempat',
            default => '-',
        };
    }

    private function priority(?string $priority): string
    {
        return match ($priority) {
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
            default => '-',
        };
    }

    private function maintenanceStatus(?string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'assigned' => 'Ditugaskan',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
            default => '-',
        };
    }
}
