<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();         // contoh: SCR-7KQ2MX
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('participant_id')->nullable()->constrained()->nullOnDelete(); // terisi kalau login Google
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->enum('jersey_size', ['XS', 'S', 'M', 'L', 'XL', 'XXL']);
            $table->string('emergency_name');
            $table->string('emergency_phone', 20);
            // pending | waiting | paid | rejected | cancelled
            $table->unsignedSmallInteger('unique_code')->default(0); // 3 digit unik di nominal bayar
            $table->string('status', 20)->default('pending');
            $table->unsignedInteger('bib_number')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['category_id', 'email']);     // 1 email hanya boleh daftar sekali per kategori
            $table->unique(['category_id', 'bib_number']); // nomor BIB unik per kategori (per event)
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
