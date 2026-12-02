<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->string('method', 20)->default('qris'); // qris | transfer
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('proof_name');                 // nama file asli
            $table->string('proof_mime', 50);             // image/png, application/pdf, ...
            $table->longText('proof_data');               // isi file (base64), aman untuk hosting serverless
            $table->string('status', 20)->default('pending'); // pending | approved | rejected
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('note')->nullable();           // alasan penolakan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
