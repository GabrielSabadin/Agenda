<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Atendentes extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'segunda_ativo', 'segunda_inicio_expediente', 'segunda_fim_expediente', 'segunda_inicio_intervalo', 'segunda_fim_intervalo',
        'terca_ativo', 'terca_inicio_expediente', 'terca_fim_expediente', 'terca_inicio_intervalo', 'terca_fim_intervalo',
        'quarta_ativo', 'quarta_inicio_expediente', 'quarta_fim_expediente', 'quarta_inicio_intervalo', 'quarta_fim_intervalo',
        'quinta_ativo', 'quinta_inicio_expediente', 'quinta_fim_expediente', 'quinta_inicio_intervalo', 'quinta_fim_intervalo',
        'sexta_ativo', 'sexta_inicio_expediente', 'sexta_fim_expediente', 'sexta_inicio_intervalo', 'sexta_fim_intervalo',
        'sabado_ativo', 'sabado_inicio_expediente', 'sabado_fim_expediente', 'sabado_inicio_intervalo', 'sabado_fim_intervalo',
        'domingo_ativo', 'domingo_inicio_expediente', 'domingo_fim_expediente', 'domingo_inicio_intervalo', 'domingo_fim_intervalo',
    ];
}