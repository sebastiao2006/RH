<?php

namespace App\Services;

/**
 * Replica a lógica de cálculo observada na fatura modelo (GLOSS2026/18):
 *
 *   - Cada item tem: preço unitário, quantidade, desconto, taxa de IVA.
 *   - subtotal = soma de (preço*qtd - desconto) de todos os itens
 *   - valor_iva = subtotal * taxa_iva / 100  (na fatura modelo era 0)
 *   - total_iliquido = subtotal + valor_iva - imposto_cativo
 *        -> é o valor BRUTO da fatura (o que o cliente deve pela fatura).
 *   - valor_retencao_fonte = total_iliquido * taxa_retencao / 100
 *        -> retenção simples sobre o valor ilíquido (não é grossing-up).
 *        No exemplo: 106.951,87 * 6,5% = 6.951,87  ✔
 *   - total_sem_retencao = total_iliquido - valor_retencao_fonte  (valor líquido a receber)
 *   - total_kz = total_iliquido  (valor final da fatura, não é afetado pela retenção)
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
        // Valor bruto da fatura (o que o cliente deve pagar pela fatura)
        $totalIliquido = round($subtotal + $valorIva - $valorImpostoCativo, 2);

        // Retenção na fonte: percentagem simples sobre o total ilíquido
        $valorRetencaoFonte = 0.0;
        if ($taxaRetencao > 0) {
            $valorRetencaoFonte = round($totalIliquido * $taxaRetencao / 100, 2);
        }

        // Valor líquido que sobra depois de retido o imposto
        $totalSemRetencao = round($totalIliquido - $valorRetencaoFonte, 2);

        // O total final da fatura é o valor ilíquido (a retenção não reduz o total faturado)
        $totalKz = $totalIliquido;

        return [
            'total_iliquido' => $totalIliquido,
            'valor_retencao_fonte' => $valorRetencaoFonte,
            'total_sem_retencao' => $totalSemRetencao,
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