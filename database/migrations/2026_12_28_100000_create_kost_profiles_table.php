<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kost_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('city', 100);
            $table->string('province', 100);
            $table->string('postal_code', 10)->nullable();

            $table->text('maps_url')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();

            $table->string('background_image')->nullable();

            $table->timestamps();
        });

        DB::table('kost_profiles')->insert([
            'id' => 1,
            'name' => 'Darussalam Kost',

            'address' => 'Jl. Sahabat Raya No. 3, Tamalanrea Indah, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan 90245',

            'city' => 'Makassar',
            'province' => 'Sulawesi Selatan',
            'postal_code' => '90245',

            'maps_url' => null,
            'latitude' => null,
            'longitude' => null,

            'phone' => null,
            'whatsapp' => null,
            'email' => null,
            'background_image' => null,

            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('kost_profiles');
    }
};
