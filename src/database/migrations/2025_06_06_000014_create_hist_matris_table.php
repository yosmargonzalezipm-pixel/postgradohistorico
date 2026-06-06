<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hist_matri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->nullable()->constrained('estudiante')->nullOnDelete();
            $table->foreignId('lapso_id')->nullable()->constrained('lapso')->nullOnDelete();
            $table->foreignId('curso_id')->nullable()->constrained('cursos')->nullOnDelete();
            $table->foreignId('programa_id')->nullable()->constrained('programa')->nullOnDelete();
            $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
            $table->foreignId('especialidad_id')->nullable()->constrained('especialidad')->nullOnDelete();
            $table->integer('nota');
            $table->integer('uc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hist_matri');
    }
};
