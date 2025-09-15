<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('dados', function (Blueprint $table) {
        $table->renameColumn('fundo-servico', 'fundo_servico');
    });
}

public function down()
{
    Schema::table('dados', function (Blueprint $table) {
        $table->renameColumn('fundo_servico', 'fundo-servico');
    });
}
};