<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->dropColumn(['times']);
            $table->time('start_time')->nullable(); 
            $table->time('end_time')->nullable(); 
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time']);
            $table->string('times')->nullable();
        });
    }
};
