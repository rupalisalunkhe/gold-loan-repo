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
        Schema::table('branches', function (Blueprint $table) {
             if (!Schema::hasColumn('branches', 'bank_account_name')) {
                $table->string('bank_account_name')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('bank_branch_name')->nullable();
                $table->string('bank_account_no')->nullable();
                $table->string('bank_ifsc_code')->nullable();
                $table->string('bank_account_type')->default('CURRENT'); // e.g., CURRENT, SAVINGS
             }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn([
                'bank_account_name',
                'bank_name',
                'bank_branch_name',
                'bank_account_no',
                'bank_ifsc_code',
                'bank_account_type'
            ]);
        });
    }
};
