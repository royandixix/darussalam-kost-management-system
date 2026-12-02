<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            throw new RuntimeException('Migrasi penolakan maintenance memerlukan MySQL/MariaDB.');
        }

        DB::statement("ALTER TABLE `maintenance_reports` MODIFY COLUMN `status` ENUM('pending','assigned','in_progress','completed','rejected') NOT NULL DEFAULT 'pending'");

        Schema::table('maintenance_reports', function (Blueprint $table): void {
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        if (DB::table('maintenance_reports')->where('status', 'rejected')->exists()) {
            throw new RuntimeException('Ada laporan ditolak. Batalkan status tersebut dahulu sebelum rollback.');
        }

        Schema::table('maintenance_reports', function (Blueprint $table): void {
            $table->dropColumn('rejection_reason');
        });

        DB::statement("ALTER TABLE `maintenance_reports` MODIFY COLUMN `status` ENUM('pending','assigned','in_progress','completed') NOT NULL DEFAULT 'pending'");
    }
};
