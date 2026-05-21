<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        // Drop the tables in the correct order to avoid foreign key constraints errors
        Schema::dropIfExists('working_days');
        Schema::dropIfExists('time_slots');
        Schema::dropIfExists('maintenance_centers');
    }

    public function down()
    {
        Schema::create('maintenance_centers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('mobile');
            $table->timestamps();
        });

        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_center_id')->constrained('maintenance_centers')->onDelete('cascade');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamps();
        });

        Schema::create('working_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_center_id')->constrained('maintenance_centers')->onDelete('cascade');
            $table->string('day');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_off')->default(false);
            $table->timestamps();
        });
    }
};
