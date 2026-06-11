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
        Schema::table('contracts', function (Blueprint $table) {
            $table->integer('working_hours_per_day')->default(480)->after('checkout_time')->comment('Target kerja dalam menit (default 8 jam)');
            $table->time('break_start')->nullable()->after('working_hours_per_day');
            $table->time('break_end')->nullable()->after('break_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['working_hours_per_day', 'break_start', 'break_end']);
        });
    }
};
