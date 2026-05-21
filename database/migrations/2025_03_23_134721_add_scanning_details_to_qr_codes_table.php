<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            if (!Schema::hasColumn('qr_codes', 'scanned_by_type')) {
                $table->string('scanned_by_type')->nullable();
            }
            if (!Schema::hasColumn('qr_codes', 'scanned_at')) {
                $table->timestamp('scanned_at')->nullable();
            }
        });
    }
    
    public function down()
    {
        Schema::table('qr_codes', function (Blueprint $table) {
            $table->dropColumn(['scanned_by_type', 'scanned_at']);
        });
    }
};
