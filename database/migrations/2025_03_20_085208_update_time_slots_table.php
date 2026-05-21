<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);

            $table->string('days'); 
            $table->string('times'); 
        });
    }

    public function down()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Reverse the changes if needed
            $table->dropColumn(['days', 'times']);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
        });
    }
};
