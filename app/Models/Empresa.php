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

    public function funcionarios()
    {
        return $this->hasMany(Funcionario::class);
    }

    public function folhasSalario()
    {
        return $this->hasMany(FolhaSalario::class);
    }
}