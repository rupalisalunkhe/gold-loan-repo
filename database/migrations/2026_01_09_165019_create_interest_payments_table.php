<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interest_payments', function (Blueprint $table) {
            $table->id();
            // Use unsignedInteger to match the types in loans and users (int(11))
            $table->unsignedInteger('loan_id');
            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
            
            $table->string('receipt_no')->unique();
            $table->date('payment_date');
            $table->string('payment_mode')->comment('Cash, Bank, Online, etc.');
            
            // Payment details - Use decimal(15,2) but we'll round in code
            $table->decimal('interest_amount', 15, 2)->default(0);
            $table->decimal('penalty_amount', 15, 2)->default(0);
            $table->decimal('pre_closing_amount', 15, 2)->default(0);
            $table->decimal('principal_paid_amount', 15, 2)->default(0);
            $table->decimal('waiver_amount', 15, 2)->default(0);
            $table->decimal('total_amount_paid', 15, 2)->default(0);
            $table->decimal('net_amount_paid', 15, 2)->default(0);
            $table->decimal('pending_interest_amount', 15, 2)->default(0);
            
            // Transaction info
            $table->string('bank_name')->nullable();
            $table->string('transaction_ref')->nullable()->comment('UTR / UPI ID');
            
            // Period details
            $table->integer('days_paid')->default(0);
            $table->integer('total_days_due')->default(0);
            $table->decimal('remaining_principal', 15, 2);
            
            $table->text('remarks')->nullable();
            
            $table->unsignedInteger('created_by_user_id');
            $table->foreign('created_by_user_id')->references('id')->on('users');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interest_payments');
    }
};
