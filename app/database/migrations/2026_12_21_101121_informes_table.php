<?php

use App\Models\Grupo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('informes',function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Grupo::class,'grupo_id')->contrained()->restrictOnDelete();
            $table->enum('tipo',['automatico','manual']);
            $table->jsonb('datos');
            $table->timestamp('generado_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informes');
    }
};
