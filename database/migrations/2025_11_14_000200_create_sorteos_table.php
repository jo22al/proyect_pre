<?php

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
        if (!Schema::hasTable('sorteos')) {
            Schema::create('sorteos', function (Blueprint $table) {
                $table->id();
                $table->date('fecha');
                $table->string('tipo_sorteo');
                $table->string('numero_ganador')->nullable();
                $table->foreignId('cliente_id')->nullable()->constrained('registro_clientes')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sorteos');
    }
};
