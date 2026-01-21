<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_loan_applications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id(); // Primary Key (BIGINT UNSIGNED)
            
            // Foreign Key ke tabel users (Penting: menggunakan foreignId())
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Detail Pinjaman 
            $table->decimal('amount', 15, 2);
            $table->integer('tenor_months');

            $table->decimal('total_repayment', 15, 2)->nullable();
            $table->date('due_date')->nullable();
            
            // Status Pengajuan 
            $table->enum('status', [
                'pending_review', 
                'approved', 
                'rejected', 
                'active',   // Sedang berjalan
                'paid',     // Lunas
                'overdue'   // Menunggak
            ])->default('pending_review');
            
            // Scoring & Penolakan 
            $table->json('scoring_data')->nullable(); 
            $table->text('rejection_reason')->nullable()->comment('Notifikasi penolakan '); 
            
            // Kontrak & Pencairan 
            $table->json('contract_details')->nullable();
            $table->string('disbursal_method')->nullable(); // transfer bank/e-wallet
            

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};