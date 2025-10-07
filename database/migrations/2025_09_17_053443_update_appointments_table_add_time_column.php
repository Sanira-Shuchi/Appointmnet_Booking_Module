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
    Schema::table('appointments', function (Blueprint $table) {
        if (!Schema::hasColumn('appointments', 'appointment_date')) {
            $table->date('appointment_date')->nullable()->after('schedule_id');
        }
        if (!Schema::hasColumn('appointments', 'appointment_time')) {
            $table->time('appointment_time')->nullable()->after('appointment_date');
        }
    });
}

public function down(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->dropColumn(['appointment_date', 'appointment_time']);
    });
}
};
