<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recibo extends Model
{
    protected $fillable = [
        'empresa_id',
        'funcionario_id',
        'folha_salario_item_id',
        'mes',
        'fecho_ponto',
        'modo_pagamento',
        'conta_bancaria',

        // Remunerações
        'salario_base',
        'horas_extras',
        'sub_transporte',
        'sub_alimentacao',
        'premio_assiduidade',
        'premio_produtividade',
        'abono_familia',
        'total_remuneracoes',

        // Descontos
        'vales',
        'faltas',
        'dias_nao_trabalhados',
        'irt',
        'inss_3',
        'outros_descontos',
        'total_descontos',

        // Resultado
        'liquido',
        'gerado_em',
    ];

    protected $casts = [
        'mes'        => 'date',
        'fecho_ponto'=> 'date',
        'gerado_em'  => 'datetime',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function folhaSalarioItem()
    {
        return $this->belongsTo(FolhaSalarioItem::class);
    }
}