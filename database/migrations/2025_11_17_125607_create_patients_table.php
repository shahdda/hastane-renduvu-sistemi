<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('ad');
            $table->string('soyad');
            $table->string('tc_kimlik_no')->nullable();
            $table->string('email')->nullable();
            $table->string('telefon')->nullable();
            $table->date('dogum_tarihi')->nullable();
            $table->string('cinsiyet')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
