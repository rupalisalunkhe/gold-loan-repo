<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('updated_by_user_id')->nullable()->after('created_by_user_id');
            $table->index('updated_by_user_id');
        });
    }

    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('updated_by_user_id');
        });
    }
};
