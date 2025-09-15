<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'servico_id',
        'servico',
        'atendente_id',
        'usuario_id',
        'data',
        'horario',
        'cancelada',
        'finalizada'
    ];
}