<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->foreignId('technician_id')->nullable()->after('user_id')
                ->constrained('technicians')->nullOnDelete();
            $table->timestamp('scanned_at')->nullable()->after('warranty_at');
        });
    }

    public function down()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropForeign(['technician_id']);
            $table->dropColumn(['technician_id', 'scanned_at']);
        });
    }
};
