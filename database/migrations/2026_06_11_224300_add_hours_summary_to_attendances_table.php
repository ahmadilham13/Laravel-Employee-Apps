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
        Schema::table('attendances', function (Blueprint $table) {
            $table->integer('work_duration_minutes')->nullable()->after('checkout_time')->comment('Durasi kerja bersih (menit)');
            $table->integer('overtime_minutes')->default(0)->after('work_duration_minutes')->comment('Total lembur (menit)');
            $table->integer('deficit_minutes')->default(0)->after('overtime_minutes')->comment('Total hutang jam (menit)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['work_duration_minutes', 'overtime_minutes', 'deficit_minutes']);
        });
    }
};
