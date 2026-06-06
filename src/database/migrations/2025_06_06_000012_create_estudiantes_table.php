<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiante', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 8);
            $table->string('primer_nombre', 50);
            $table->string('segundo_nombre', 50)->nullable();
            $table->string('primer_apellido', 50);
            $table->string('segundo_apellido', 50)->nullable();
            $table->string('nacionalidad', 50);
            $table->date('fecha_nacimiento');
            $table->string('sexo', 20);
            $table->longText('direccion')->nullable();
            $table->string('telefono_movil', 12)->nullable();
            $table->string('telefono_local', 12)->nullable();
            $table->string('email', 255);
            $table->string('salf', 255)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('estado_civil', 20);
            $table->foreignId('pais_id')->nullable()->constrained('pais')->nullOnDelete();
            $table->foreignId('estado_id')->nullable()->constrained('estados')->nullOnDelete();
            $table->foreignId('ciudad_id')->nullable()->constrained('ciudades')->nullOnDelete();
            $table->foreignId('municipio_id')->nullable()->constrained('municipios')->nullOnDelete();
            $table->string('twitter', 20)->nullable();
            $table->foreignId('universidad_id')->nullable()->constrained('universidades')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiante');
    }
};
