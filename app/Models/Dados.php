<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dados extends Model
{
    protected $fillable = [
        'youtube',
        'instagram',
        'facebook',
        'telefone',
        'celular',
        'navegacao',
        'text_navegacao',
        'rodape',
        'text_rodape',
        'fundo',
        'titulo',
        'servico',
        'fundo_servico',
        'id_empresa'
    ];
}