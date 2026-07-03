<?php

namespace App\Services;

/**
 * Replica a lógica de cálculo observada na fatura modelo (GLOSS2026/18):
 *
 *   - Cada item tem: preço unitário, quantidade, desconto, taxa de IVA.
 *   - subtotal = soma de (preço*qtd - desconto) de todos os itens
 *   - valor_iva = subtotal * taxa_iva / 100  (na fatura modelo era 0)
 *   - total_sem_retencao = subtotal + valor_iva - imposto_cativo  (valor "líquido")
 *   - valor_retencao_fonte = total_sem_retencao * taxa_retencao / (100 - taxa_retencao)
 *        -> é um "grossing-up": garante que, depois de retido o imposto,
 *           o valor líquido que sobra é exactamente total_sem_retencao.
 *        No exemplo: 100.000 / (1-0.065) - 100.000 = 6.951,87  ✔
 *   - total_iliquido = total_sem_retencao + valor_retencao_fonte  (valor BRUTO faturado)
 *   - total_kz = total_iliquido  (valor final da fatura)
 */
class FaturaCalculoService
{
    /**
     * Calcula os totais de cada item a partir dos dados brutos enviados pelo formulário.
     *
     * @param  array<int, array{preco_unitario: float, quantidade: float, desconto: float, taxa_iva: float}>  $itens
     * @return array{itens: array, subtotal: float, valor_desconto: float, valor_iva: float}
     */
    public static function calcularItens(array $itens): array
    {
        $subtotal = 0.0;
        $valorDesconto = 0.0;
        $valorIva = 0.0;

        foreach ($itens as &$item) {
            $preco = (float) ($item['preco_unitario'] ?? 0);
            $qtd = (float) ($item['quantidade'] ?? 1);
            $desconto = (float) ($item['desconto'] ?? 0);
            $taxaIva = (float) ($item['taxa_iva'] ?? 0);

            $totalSemImposto = round(($preco * $qtd) - $desconto, 2);
            $ivaItem = round($totalSemImposto * $taxaIva / 100, 2);

            $item['total_sem_imposto'] = $totalSemImposto;

            $subtotal += $totalSemImposto;
            $valorDesconto += $desconto;
            $valorIva += $ivaItem;
        }
        unset($item);

        return [
            'itens' => $itens,
            'subtotal' => round($subtotal, 2),
            'valor_desconto' => round($valorDesconto, 2),
            'valor_iva' => round($valorIva, 2),
        ];
    }

    /**
     * Calcula os totais gerais da fatura (retenção na fonte, ilíquido, total final).
     */
    public static function calcularTotais(
        float $subtotal,
        float $valorIva,
        float $taxaRetencao,
        float $valorImpostoCativo = 0.0
    ): array {
        $totalSemRetencao = round($subtotal + $valorIva - $valorImpostoCativo, 2);

        $valorRetencaoFonte = 0.0;
        if ($taxaRetencao > 0 && $taxaRetencao < 100) {
            $valorRetencaoFonte = round($totalSemRetencao * $taxaRetencao / (100 - $taxaRetencao), 2);
        }

        $totalIliquido = round($totalSemRetencao + $valorRetencaoFonte, 2);
        $totalKz = $totalIliquido;

        return [
            'total_sem_retencao' => $totalSemRetencao,
            'valor_retencao_fonte' => $valorRetencaoFonte,
            'total_iliquido' => $totalIliquido,
            'total_kz' => $totalKz,
        ];
    }

    /**
     * Atalho: recebe os itens crus + as taxas e devolve TUDO já calculado
     * (itens com total_sem_imposto preenchido + todos os totais da fatura).
     */
    public static function calcularFatura(array $itens, float $taxaRetencao, float $valorImpostoCativo = 0.0): array
    {
        $resultadoItens = self::calcularItens($itens);

        $totais = self::calcularTotais(
            $resultadoItens['subtotal'],
            $resultadoItens['valor_iva'],
            $taxaRetencao,
            $valorImpostoCativo
        );

        return array_merge($resultadoItens, $totais);
    }
}
