<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolhaSalarioItem extends Model
{
    protected $table = 'folha_salario_itens';

    protected $fillable = [
        'folha_salario_id', 'funcionario_id',
        'salario_base', 'sub_transporte', 'sub_alimentacao',
        'abono_falta', 'salario_bruto', 'inss_3', 'inss_8',
        'irt', 'salario_liquido'
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function folha()
    {
        return $this->belongsTo(FolhaSalario::class, 'folha_salario_id');
    }
}