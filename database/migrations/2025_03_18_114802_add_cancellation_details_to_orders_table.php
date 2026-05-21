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
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_canceled')->default(false); // Add is_canceled column
            $table->string('canceled_by')->nullable(); // Add canceled_by column
            $table->text('note')->nullable(); // Add note column
            $table->foreignId('canceled_by_id')->nullable()->constrained('users')->onDelete('set null'); // Add canceled_by_id column (foreign key to users table)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('is_canceled'); // Drop is_canceled column
            $table->dropColumn('canceled_by'); // Drop canceled_by column
            $table->dropColumn('note'); // Drop note column
            $table->dropForeign(['canceled_by_id']); // Drop foreign key constraint
            $table->dropColumn('canceled_by_id'); // Drop canceled_by_id column
        });
    }
};
