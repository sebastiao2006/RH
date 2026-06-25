<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Funcionario extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'empresa_id',
        'nome',
        'bi',
        'nif',
        'data_nascimento',
        'genero',
        'nacionalidade',
        'email',
        'telefone',
        'endereco',
        'cargo',
        'departamento',
        'data_admissao',
        'tipo_contrato',
        'salario',
        'inss',
        'foto',
        'password',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'data_nascimento' => 'date',
        'data_admissao' => 'date',
        'salario' => 'decimal:2',
    ];

    // ── Relações ──────────────────────────────────
    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function folhaItens()
    {
        return $this->hasMany(FolhaSalarioItem::class);
    }

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }

}