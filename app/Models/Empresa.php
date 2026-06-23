<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'nome',
        'nif',
        'inss',
        'telefone',
        'email',
        'localizacao',
        'representante',
        'regime',
        'logo',
    ];
}