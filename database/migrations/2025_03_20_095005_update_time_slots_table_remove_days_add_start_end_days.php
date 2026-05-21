<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Remove the `days` column
            $table->dropColumn('days');

            // Add `start_day` and `end_day` columns
            $table->string('start_day')->nullable(); // Start day (e.g., "Saturday")
            $table->string('end_day')->nullable();   // End day (e.g., "Thursday")
        });
    }

    public function down()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Reverse the changes if needed
            $table->string('days')->nullable();
            $table->dropColumn(['start_day', 'end_day']);
        });
    }
};
