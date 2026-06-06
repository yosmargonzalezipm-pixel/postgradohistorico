<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('especialidad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programa_id')->nullable()->constrained('programa')->nullOnDelete();
            $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
            $table->string('codigo', 20);
            $table->string('nombre', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('especialidad');
    }
};
