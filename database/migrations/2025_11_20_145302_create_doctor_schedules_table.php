<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->string('day_of_week'); // 'monday', 'tuesday', etc. or 'all' for all days
            $table->time('start_time'); // e.g., 09:00
            $table->time('end_time'); // e.g., 17:00
            $table->integer('session_duration'); // in minutes, e.g., 15
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['doctor_id', 'day_of_week']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
