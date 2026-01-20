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
        Schema::table('loans', function (Blueprint $table) {
            // $table->unsignedBigInteger('gold_packet_id')->nullable()->change(); // Skipped due to FK constraint and not strictly needed for current flow
            $table->decimal('payment_cash', 15, 2)->default(0)->after('status');
            $table->decimal('payment_bank', 15, 2)->default(0)->after('payment_cash');
            $table->string('payment_bank_name')->nullable()->after('payment_bank');
            $table->string('payment_transaction_ref')->nullable()->after('payment_bank_name');
            $table->decimal('payment_others', 15, 2)->default(0)->after('payment_transaction_ref');
            $table->decimal('processing_fee', 15, 2)->default(0)->after('payment_others');
            $table->string('sanction_letter_path')->nullable()->after('processing_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->unsignedBigInteger('gold_packet_id')->nullable(false)->change();
            $table->dropColumn([
                'payment_cash',
                'payment_bank',
                'payment_bank_name',
                'payment_transaction_ref',
                'payment_others',
                'processing_fee',
                'sanction_letter_path'
            ]);
        });
    }
};
