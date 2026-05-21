<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->decimal('user_points', 10, 2)->after('points');
            $table->decimal('technician_points', 10, 2)->after('user_points');
            $table->decimal('vendor_points', 10, 2)->after('technician_points');

            $table->boolean('user_scanned')->default(false)->after('status');
            $table->boolean('technician_scanned')->default(false)->after('user_scanned');
            $table->boolean('vendor_scanned')->default(false)->after('technician_scanned');

            $table->timestamp('user_scanned_at')->nullable()->after('scanned_at');
            $table->timestamp('technician_scanned_at')->nullable()->after('user_scanned_at');
            $table->timestamp('vendor_scanned_at')->nullable()->after('technician_scanned_at');

            $table->foreignId('vendor_id')->nullable()->after('technician_id');

            $table->foreign('vendor_id')->references('id')->on('vendors')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->dropColumn([
                'user_points',
                'technician_points',
                'vendor_points',
                'user_scanned',
                'technician_scanned',
                'vendor_scanned',
                'user_scanned_at',
                'technician_scanned_at',
                'vendor_scanned_at',
                'vendor_id'
            ]);
        });
    }
};
