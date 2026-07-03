<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fatura extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'numero', 'empresa_id', 'data_emissao', 'data_vencimento', 'data_ref_doc',
        'mes_referencia', 'observacao', 'regime',
        'taxa_retencao', 'taxa_iva',
        'subtotal', 'valor_desconto', 'valor_iva', 'valor_imposto_cativo',
        'valor_retencao_fonte', 'total_sem_retencao', 'total_iliquido', 'total_kz',
        'estado', 'user_id',
    ];

    protected $casts = [
        'data_emissao' => 'date',
        'data_vencimento' => 'date',
        'taxa_retencao' => 'decimal:2',
        'taxa_iva' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'valor_desconto' => 'decimal:2',
        'valor_iva' => 'decimal:2',
        'valor_imposto_cativo' => 'decimal:2',
        'valor_retencao_fonte' => 'decimal:2',
        'total_sem_retencao' => 'decimal:2',
        'total_iliquido' => 'decimal:2',
        'total_kz' => 'decimal:2',
    ];

    public function empresa()
    {
        // Ajusta o namespace/nome do model Empresa se for diferente no teu projeto
        return $this->belongsTo(Empresa::class);
    }

    public function itens()
    {
        return $this->hasMany(FaturaItem::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Nome do mês de referência por extenso, ex: "MAIO 2026"
     */
    public function getMesReferenciaExtensoAttribute(): string
    {
        $meses = [
            1 => 'JANEIRO', 2 => 'FEVEREIRO', 3 => 'MARÇO', 4 => 'ABRIL',
            5 => 'MAIO', 6 => 'JUNHO', 7 => 'JULHO', 8 => 'AGOSTO',
            9 => 'SETEMBRO', 10 => 'OUTUBRO', 11 => 'NOVEMBRO', 12 => 'DEZEMBRO',
        ];

        [$ano, $mes] = explode('-', $this->mes_referencia);

        return ($meses[(int) $mes] ?? '') . ' ' . $ano;
    }

    /**
     * Gera o próximo número de fatura no formato PREFIXO+ANO/SEQUENCIAL
     * ex: GLOSS2026/18
     */
    public static function gerarNumero(?string $prefixo = null): string
    {
        $prefixo = $prefixo ?? ConfiguracaoEmissor::atual()->prefixo_fatura;
        $ano = now()->year;

        $ultima = static::where('numero', 'like', "{$prefixo}{$ano}/%")
            ->withTrashed()
            ->orderByDesc('id')
            ->first();

        $sequencial = 1;
        if ($ultima) {
            $partes = explode('/', $ultima->numero);
            $sequencial = ((int) end($partes)) + 1;
        }

        return "{$prefixo}{$ano}/{$sequencial}";
    }
}
