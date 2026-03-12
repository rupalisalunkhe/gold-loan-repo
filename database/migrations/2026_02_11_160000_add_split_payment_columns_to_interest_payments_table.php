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
        Schema::table('interest_payments', function (Blueprint $table) {
            $table->decimal('payment_cash', 15, 2)->default(0)->after('payment_mode');
            $table->decimal('payment_bank', 15, 2)->default(0)->after('payment_cash');
            $table->decimal('payment_others', 15, 2)->default(0)->after('payment_bank');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interest_payments', function (Blueprint $table) {
            $table->dropColumn(['payment_cash', 'payment_bank', 'payment_others']);
        });
    }
};
