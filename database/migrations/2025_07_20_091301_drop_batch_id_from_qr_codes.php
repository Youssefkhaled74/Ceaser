<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['batch_id']);

            // Then drop the column
            $table->dropColumn('batch_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->uuid('batch_id')->nullable()->index();
            $table->foreign('batch_id')
                ->references('id')
                ->on('q_r_code_batches')
                ->onDelete('set null');
        });
    }
};
