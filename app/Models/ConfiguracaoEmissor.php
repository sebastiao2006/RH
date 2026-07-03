<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracaoEmissor extends Model
{
    protected $table = 'configuracoes_emissores';

    protected $fillable = [
        'nome', 'nif', 'telefone', 'site', 'email', 'endereco',
        'banco', 'numero_conta', 'iban', 'logotipo',
        'prefixo_fatura', 'taxa_retencao_padrao', 'taxa_iva_padrao',
    ];

    /**
     * Retorna sempre o primeiro (e único) registo de configuração.
     * Se ainda não existir, cria um com valores por omissão.
     */
    public static function atual(): self
    {
        return static::first() ?? static::create([
            'nome' => 'A DEFINIR',
            'prefixo_fatura' => 'FAT',
            'taxa_retencao_padrao' => 6.5,
            'taxa_iva_padrao' => 0,
        ]);
    }
}
