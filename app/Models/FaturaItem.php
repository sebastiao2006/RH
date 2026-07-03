<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaturaItem extends Model
{
    protected $table = 'fatura_itens';

    protected $fillable = [
        'fatura_id', 'cod_produto', 'descricao', 'preco_unitario',
        'unidade', 'quantidade', 'desconto', 'taxa_iva', 'total_sem_imposto',
    ];

    protected $casts = [
        'preco_unitario' => 'decimal:2',
        'quantidade' => 'decimal:2',
        'desconto' => 'decimal:2',
        'taxa_iva' => 'decimal:2',
        'total_sem_imposto' => 'decimal:2',
    ];

    public function fatura()
    {
        return $this->belongsTo(Fatura::class);
    }
}
