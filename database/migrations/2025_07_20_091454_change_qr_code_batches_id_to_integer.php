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
        Schema::table('q_r_code_batches', function (Blueprint $table) {
            $table->dropPrimary(); // Drop UUID primary key
            $table->dropColumn('id'); // Drop UUID column
        });

        Schema::table('q_r_code_batches', function (Blueprint $table) {
            $table->bigIncrements('id'); // Add auto-incrementing integer ID
        });
    }

    public function down()
    {
        Schema::table('q_r_code_batches', function (Blueprint $table) {
            $table->dropPrimary();
            $table->dropColumn('id');
        });

        Schema::table('q_r_code_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();
        });
    }
};
