<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapso', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->boolean('activo')->nullable();
            $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapso');
    }
};
