<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_center_id')->constrained('maintenance_centers')->onDelete('cascade');
            $table->string('day'); // Day of the week (e.g., "Monday")
            $table->time('time'); // Time of the request (e.g., "14:00:00")
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_requests');
    }
};
