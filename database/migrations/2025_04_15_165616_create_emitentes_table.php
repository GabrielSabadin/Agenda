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
        Schema::create('emitentes', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['fisica', 'juridica']);
            $table->string('cpf')->nullable();
            $table->string('cnpj')->nullable();
            $table->string('razao_social');
            $table->string('nome_fantasia');
            $table->string('uf', 2);
            $table->string('municipio');
            $table->string('cep', 10);
            $table->string('identificador');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emitentes');
    }
};
