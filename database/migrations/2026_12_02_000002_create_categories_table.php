<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');                       // 10K, 21K
            $table->string('title');                      // Fun Run, Half Marathon
            $table->decimal('distance_km', 4, 1);
            $table->unsignedInteger('price');             // rupiah
            $table->unsignedInteger('quota');
            $table->unsignedInteger('bib_start');         // 10K mulai 10001, 21K mulai 21001
            $table->time('start_time')->nullable();       // jam flag-off
            $table->string('theme', 20)->default('lime'); // warna kartu di tampilan
            $table->json('route')->nullable();            // titik-titik rute lari [{lat, lng, name}]
            $table->json('route_path')->nullable();       // jalur lengkap mengikuti jalan (hasil routing)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
