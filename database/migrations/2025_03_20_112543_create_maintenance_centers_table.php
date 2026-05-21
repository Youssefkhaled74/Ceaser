<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maintenance_centers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('latitude', 10, 8); // Latitude with 8 decimal places
            $table->decimal('longitude', 11, 8); // Longitude with 8 decimal places
            $table->string('mobile');
            $table->text('note')->nullable(); // Optional note field
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_centers');
    }
};
