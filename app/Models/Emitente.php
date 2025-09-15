<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emitente extends Model
{
    protected $fillable = [
        'tipo',
        'cpf',
        'cnpj',
        'razao_social',
        'nome_fantasia',
        'uf',
        'municipio',
        'cep',
        'identificador'
    ];
}