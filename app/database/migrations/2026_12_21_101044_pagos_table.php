<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Usuario;
use App\Models\Grupo;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos',function(Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Grupo::class,'grupo_id')->constrained('grupos')->restrictOnDelete();
            $table->foreignIdFor(Usuario::class,'pagador_id')->constrained('usuarios')->rectrictOnDelete();
            $table->foreignIdFor(Usuario::class,'receptor_id')->constrained('usuarios')->restrictOnDelete();
            $table->double('importe',12,2);
            $table->date('fecha');
            $table->string('nota')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
