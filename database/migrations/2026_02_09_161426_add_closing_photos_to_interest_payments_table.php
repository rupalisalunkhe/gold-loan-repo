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
            $table->string('customer_photo_at_closing')->nullable()->after('attachment');
            $table->string('gold_photo_at_closing')->nullable()->after('customer_photo_at_closing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interest_payments', function (Blueprint $table) {
            $table->dropColumn(['customer_photo_at_closing', 'gold_photo_at_closing']);
        });
    }
};
