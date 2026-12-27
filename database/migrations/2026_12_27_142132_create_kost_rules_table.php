<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kost_rules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $rules = [
        [
            'title' => 'Khusus Putri',
            'description' => 'Darussalam Kost diperuntukkan khusus bagi penghuni perempuan.',
        ],
        [
            'title' => 'Kebersihan Lingkungan',
            'description' => 'Penghuni wajib menjaga kebersihan kamar, fasilitas, dan lingkungan kos.',
        ],
        [
            'title' => 'Keamanan dan Ketertiban',
            'description' => 'Penghuni wajib menjaga keamanan dan ketertiban lingkungan kos.',
        ],
        [
            'title' => 'Pembayaran Sewa',
            'description' => 'Penghuni wajib melakukan pembayaran biaya sewa tepat waktu sesuai ketentuan yang berlaku.',
        ],
        [
            'title' => 'Penggunaan Listrik',
            'description' => 'Setiap kamar memiliki meteran listrik (kWh) masing-masing. Gunakan listrik secara bijak dan bertanggung jawab.',
        ],
        [
            'title' => 'Pelaporan Kerusakan',
            'description' => 'Kerusakan fasilitas kamar dapat dilaporkan melalui menu Perbaikan pada aplikasi.',
        ],
        [
            'title' => 'Pemeliharaan Fasilitas',
            'description' => 'Penghuni wajib menjaga dan menggunakan fasilitas kamar dengan baik.',
        ],
        [
            'title' => 'Kenyamanan Bersama',
            'description' => 'Penghuni dilarang melakukan kegiatan yang mengganggu kenyamanan penghuni lainnya.',
        ],
    ];

        $now = now();

        foreach ($rules as $index => $rule) {
            DB::table('kost_rules')->insert([
                'title' => $rule['title'],
                'description' => $rule['description'],
                'sort_order' => $index + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kost_rules');
    }
};
