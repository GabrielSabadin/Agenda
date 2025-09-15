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
        Schema::create('dados', function (Blueprint $table) {
            $table->id();
            $table->string('youtube')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('telefone')->nullable();
            $table->string('celular')->nullable();
            $table->string('navegacao');
            $table->string('text_navegacao');
            $table->string('rodape');
            $table->string('text_rodape');
            $table->string('fundo');
            $table->string('titulo');
            $table->string('servico');
            $table->string('fundo-servico');
            $table->string('id_empresa');
            $table->timestamps();
        });
    }

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dados');
    }
};