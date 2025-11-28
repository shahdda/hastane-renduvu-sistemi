<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_available_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->date('available_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('session_duration')->default(15); // 
            $table->boolean('is_active')->default(true);
            $table->string('notes')->nullable(); // 
            $table->timestamps();
            
            $table->index(['doctor_id', 'available_date', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_available_dates');
    }
};
