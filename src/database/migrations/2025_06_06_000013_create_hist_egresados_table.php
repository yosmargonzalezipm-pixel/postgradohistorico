<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hist_egresado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->nullable()->constrained('estudiante')->nullOnDelete();
            $table->foreignId('promocion_id')->nullable()->constrained('promociones')->nullOnDelete();
            $table->double('indice')->nullable();
            $table->integer('posicion_gen')->nullable();
            $table->integer('total_gen')->nullable();
            $table->integer('posicion_esp')->nullable();
            $table->integer('total_esp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hist_egresado');
    }
};
