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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servico_id')->constrained(); 
            $table->string('servico');
            $table->foreignId('atendente_id')->constrained('atendentes');
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->date('data');
            $table->time('horario');
            $table->string('cancelada')->default('não');
            $table->string('finalizada')->default('não');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};