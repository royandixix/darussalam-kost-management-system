<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE payments
            ADD installment TINYINT UNSIGNED NOT NULL DEFAULT 1,
            ADD is_dp TINYINT(1) NOT NULL DEFAULT 0,
            ADD balance_due_at DATETIME NULL,
            ADD reminded_at DATETIME NULL,
            ADD UNIQUE KEY payments_booking_stage_unique
                (booking_id, installment),
            DROP INDEX payments_booking_id_unique
        ");
    }

    public function down(): void
    {
        if (
            DB::table('payments')
                ->where('is_dp', 1)
                ->orWhere('installment', 2)
                ->exists()
        ) {
            throw new RuntimeException(
                'Rollback dibatalkan karena terdapat transaksi DP.'
            );
        }

        DB::statement("
            ALTER TABLE payments
            ADD UNIQUE KEY payments_booking_id_unique (booking_id),
            DROP INDEX payments_booking_stage_unique,
            DROP COLUMN installment,
            DROP COLUMN is_dp,
            DROP COLUMN balance_due_at,
            DROP COLUMN reminded_at
        ");
    }
};
