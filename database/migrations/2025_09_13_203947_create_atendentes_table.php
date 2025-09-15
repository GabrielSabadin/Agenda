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
        Schema::create('atendentes', function (Blueprint $table) {
            $table->id();

            $table->string('nome');
            $table->string('email')->unique();

            $dias = ['segunda', 'terca', 'quarta', 'quinta', 'sexta', 'sabado', 'domingo'];

            foreach ($dias as $dia) {
                $table->boolean("{$dia}_ativo")->default(false);
                $table->time("{$dia}_inicio_expediente")->nullable();
                $table->time("{$dia}_fim_expediente")->nullable();
                $table->time("{$dia}_inicio_intervalo")->nullable();
                $table->time("{$dia}_fim_intervalo")->nullable();
            }

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atendentes');
    }
};