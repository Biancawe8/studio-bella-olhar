<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    protected $fillable = [
        'user_id',
        'cliente_nome',
        'cliente_telefone',
        'servico',
        'data',
        'horario',
        'foto',
    ];
}