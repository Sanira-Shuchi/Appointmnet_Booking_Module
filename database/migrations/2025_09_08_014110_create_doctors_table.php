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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->string('specialization')->nullable();  // Field / Subject
    $table->string('phone')->nullable();          // Contact Number
    $table->string('photo')->nullable();          // Profile Picture Path
    $table->text('description')->nullable();      // Bio / Description
    $table->timestamps();   
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
