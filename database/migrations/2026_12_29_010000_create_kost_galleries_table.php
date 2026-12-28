<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kost_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $photos = [
            [
                'title' => 'Tampak Depan',
                'file' => 'kost-gallery/tampak-depan.jpg',
                'description' => 'Bangunan Darussalam Kost',
            ],
            [
                'title' => 'Lingkungan Kos',
                'file' => 'kost-gallery/lorong-kos.jpg',
                'description' => 'Akses menuju kamar penghuni',
            ],
            [
                'title' => 'Ketentuan Parkir',
                'file' => 'kost-gallery/aturan-parkir.jpg',
                'description' => 'Parkir kendaraan secara tertib',
            ],
            [
                'title' => 'Ketentuan Tamu',
                'file' => 'kost-gallery/aturan-tamu.jpg',
                'description' => 'Tidak menerima tamu laki-laki',
            ],
        ];

        $now = now();

        foreach ($photos as $index => &$photo) {
            $photo['sort_order'] = $index + 1;
            $photo['is_active'] = true;
            $photo['created_at'] = $now;
            $photo['updated_at'] = $now;
        }

        unset($photo);

        DB::table('kost_galleries')->insert($photos);
    }

    public function down(): void
    {
        Schema::dropIfExists('kost_galleries');
    }
};
