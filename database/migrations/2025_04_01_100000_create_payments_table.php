<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_payments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key ke tabel loan_applications (Penting: menggunakan foreignId())
            // Kolom ini akan merujuk ke `id` di tabel `loan_applications`
            $table->foreignId('loan_application_id')
                  ->constrained('loan_applications') // Merujuk ke tabel yang benar
                  ->onDelete('cascade');
                  
            // Detail Pembayaran 
            $table->decimal('due_amount', 15, 2);
            $table->date('due_date');
            
            // Status & Monitoring 
            $table->enum('status', ['due', 'paid', 'late'])->default('due');
            $table->decimal('penalty_amount', 15, 2)->default(0); 
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable(); // VA/QRIS/Bank 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};