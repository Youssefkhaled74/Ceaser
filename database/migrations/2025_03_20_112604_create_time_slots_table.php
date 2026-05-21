<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_center_id')->constrained('maintenance_centers')->onDelete('cascade');
            $table->string('day'); // Day of the week (e.g., "Monday")
            $table->time('start_time')->default('12:00:00'); // Default start time
            $table->time('end_time')->default('21:00:00'); // Default end time
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('time_slots');
    }
};
