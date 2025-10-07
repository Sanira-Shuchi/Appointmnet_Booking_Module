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
            $table->string('manual_name')->nullable()->after('user_id');
            $table->string('manual_phone')->nullable()->after('manual_name');
            $table->integer('manual_age')->nullable()->after('manual_phone');
            $table->string('manual_gender')->nullable()->after('manual_age');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['manual_name', 'manual_phone', 'manual_age', 'manual_gender']);
        });
    }
};
