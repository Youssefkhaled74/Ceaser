<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Drop the `start_day` and `end_day` columns
            $table->dropColumn(['start_day', 'end_day']);
        });
    }

    public function down()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Reverse the changes if needed
            $table->string('start_day')->nullable();
            $table->string('end_day')->nullable();
        });
    }
};
