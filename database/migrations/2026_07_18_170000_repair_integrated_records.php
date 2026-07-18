<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $this->repairVerifiedPayments();
            $this->repairTenants();
            $this->repairRooms();
        });
    }

    public function down(): void
    {
        // Migrasi ini hanya menormalkan data lama dan sengaja tidak dibalik.
    }

    private function repairVerifiedPayments(): void
    {
        DB::table('payments')
            ->where('status', 'verified')
            ->orderBy('id')
            ->each(function (object $payment): void {
                DB::table('bookings')
                    ->where('id', $payment->booking_id)
                    ->whereNotIn('status', ['approved', 'completed'])
                    ->update([
                        'status' => 'approved',
                        'updated_at' => now(),
                    ]);
            });
    }

    private function repairTenants(): void
    {
        DB::table('bookings')
            ->join('users', 'users.id', '=', 'bookings.user_id')
            ->join('payments', 'payments.booking_id', '=', 'bookings.id')
            ->select([
                'bookings.id as booking_id',
                'bookings.user_id',
                'bookings.room_id',
                'bookings.check_in_date',
                'bookings.status as booking_status',
                'users.name',
                'users.phone',
                'users.email',
                'payments.status as payment_status',
            ])
            ->orderBy('bookings.id')
            ->each(function (object $record): void {
                $active = $record->booking_status === 'approved'
                    && $record->payment_status === 'verified';

                $tenantData = [
                    'user_id' => $record->user_id,
                    'name' => $record->name,
                    'phone' => $record->phone ?: '-',
                    'email' => $record->email,
                    'room_id' => $record->room_id,
                    'check_in_date' => $record->check_in_date,
                    'status' => $active ? 'active' : 'inactive',
                    'updated_at' => now(),
                ];

                $tenantExists = DB::table('tenants')
                    ->where('booking_id', $record->booking_id)
                    ->exists();

                if ($tenantExists) {
                    DB::table('tenants')
                        ->where('booking_id', $record->booking_id)
                        ->update($tenantData);
                } else {
                    DB::table('tenants')->insert([
                        'booking_id' => $record->booking_id,
                        ...$tenantData,
                        'created_at' => now(),
                    ]);
                }
            });

        DB::table('tenants')
            ->whereNotNull('booking_id')
            ->whereNotIn('booking_id', function ($query): void {
                $query->select('id')
                    ->from('bookings')
                    ->where('status', 'approved');
            })
            ->update([
                'status' => 'inactive',
                'updated_at' => now(),
            ]);
    }

    private function repairRooms(): void
    {
        DB::table('rooms')
            ->whereIn('id', function ($query): void {
                $query->select('room_id')
                    ->from('bookings')
                    ->where('status', 'approved');
            })
            ->where('status', '!=', 'maintenance')
            ->update([
                'status' => 'occupied',
                'updated_at' => now(),
            ]);

        DB::table('rooms')
            ->where('status', 'occupied')
            ->whereNotIn('id', function ($query): void {
                $query->select('room_id')
                    ->from('bookings')
                    ->where('status', 'approved');
            })
            ->update([
                'status' => 'available',
                'updated_at' => now(),
            ]);
    }
};
