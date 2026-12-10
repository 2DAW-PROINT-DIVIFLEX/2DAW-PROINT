<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupo_usuario', function (Blueprint $table) {
            $table->foreignId('id_usuario')->constrained('usuarios')->cascadeOnDelete();
            $table->foreignId('id_grupo')->constrained('grupos')->cascadeOnDelete();
            $table->enum('rol', ['admin', 'miembro'])->default('miembro');
            $table->timestamps();

            $table->primary(['id_usuario', 'id_grupo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupo_usuario');
    }
};
