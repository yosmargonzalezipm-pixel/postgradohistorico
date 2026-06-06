<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promociones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
            $table->string('nombre', 80);
            $table->date('fechapromocion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promociones');
    }
};
