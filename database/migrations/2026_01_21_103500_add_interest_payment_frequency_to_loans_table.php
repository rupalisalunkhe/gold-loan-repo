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
            if (!Schema::hasColumn('loans', 'interest_payment_frequency')) {
                $table->string('interest_payment_frequency')->default('MONTHLY')->after('interest_rate');
            } else {
                // If it exists but is not string, change it? 
                // Or just assume if it exists we are good?
                // If it was integer, we might need to change it to string.
                // Let's modify it to be string just in case.
                $table->string('interest_payment_frequency')->default('MONTHLY')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('interest_payment_frequency');
        });
    }
};
