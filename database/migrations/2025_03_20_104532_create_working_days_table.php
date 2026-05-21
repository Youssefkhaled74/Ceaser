<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('working_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_center_id')->constrained('maintenance_centers')->onDelete('cascade');
            $table->string('day'); // Day of the week (e.g., "Monday")
            $table->time('start_time')->nullable(); // Start time (e.g., "09:00:00")
            $table->time('end_time')->nullable(); // End time (e.g., "17:00:00")
            $table->boolean('is_off')->default(false); // Mark the day as off
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('working_days');
    }
};
