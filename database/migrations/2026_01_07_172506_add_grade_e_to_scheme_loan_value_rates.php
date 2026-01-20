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
        DB::statement("ALTER TABLE `scheme_loan_value_rates` MODIFY `grade` ENUM('A','B','C','D','E') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `scheme_loan_value_rates` MODIFY `grade` ENUM('A','B','C','D') NOT NULL");
    }
};
