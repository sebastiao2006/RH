<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracaoEmissor;
use App\Models\Empresa;
use App\Models\Fatura;
use App\Models\FaturaItem;
use App\Services\FaturaCalculoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Font as WordFont;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FaturaController extends Controller
{
    /**
     * Lista de faturas emitidas, com filtro simples por empresa/mês.
     */
    public function index(Request $request)
    {
        $faturas = Fatura::with('empresa')
            ->when($request->empresa_id, fn ($q) => $q->where('empresa_id', $request->empresa_id))
            ->when($request->mes_referencia, fn ($q) => $q->where('mes_referencia', $request->mes_referencia))
            ->orderByDesc('data_emissao')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $empresas = Empresa::orderBy('nome')->get();

        return view('faturas.index', compact('faturas', 'empresas'));
    }

    /**
     * Formulário de "Emitir Fatura": escolher empresa (cliente), mês de
     * referência e preencher/ajustar os itens de serviço.
     */
    public function create()
    {
        $empresas = Empresa::orderBy('nome')->get();
        $emissor = ConfiguracaoEmissor::atual();
        $numeroSugerido = Fatura::gerarNumero($emissor->prefixo_fatura);

        return view('faturas.create', compact('empresas', 'emissor', 'numeroSugerido'));
    }

    /**
     * Guarda a fatura, calculando automaticamente os totais com base
     * na lógica da fatura modelo (ver FaturaCalculoService).
     */
    public function store(Request $request)
    {
        $dados = $this->validarFatura($request);

        $fatura = DB::transaction(function () use ($dados) {
            $calculo = FaturaCalculoService::calcularFatura(
                $dados['itens'],
                (float) $dados['taxa_retencao'],
                (float) ($dados['valor_imposto_cativo'] ?? 0)
            );

            $emissor = ConfiguracaoEmissor::atual();

            $fatura = Fatura::create([
                'numero' => Fatura::gerarNumero($emissor->prefixo_fatura),
                'empresa_id' => $dados['empresa_id'],
                'data_emissao' => $dados['data_emissao'],
                'data_vencimento' => $dados['data_vencimento'],
                'data_ref_doc' => $dados['data_ref_doc'] ?? null,
                'mes_referencia' => $dados['mes_referencia'],
                'observacao' => $dados['observacao'] ?: $this->observacaoPadrao($dados['mes_referencia']),
                'regime' => $dados['regime'] ?? 'Geral',
                'taxa_retencao' => $dados['taxa_retencao'],
                'taxa_iva' => $dados['taxa_iva'] ?? 0,
                'subtotal' => $calculo['subtotal'],
                'valor_desconto' => $calculo['valor_desconto'],
                'valor_iva' => $calculo['valor_iva'],
                'valor_imposto_cativo' => $dados['valor_imposto_cativo'] ?? 0,
                'valor_retencao_fonte' => $calculo['valor_retencao_fonte'],
                'total_sem_retencao' => $calculo['total_sem_retencao'],
                'total_iliquido' => $calculo['total_iliquido'],
                'total_kz' => $calculo['total_kz'],
                'estado' => 'emitida',
                'user_id' => Auth::id(),
            ]);

            foreach ($calculo['itens'] as $item) {
                $fatura->itens()->create($item);
            }

            return $fatura;
        });

        return redirect()
            ->route('faturas.show', $fatura)
            ->with('sucesso', "Fatura {$fatura->numero} emitida com sucesso.");
    }

    public function show(Fatura $fatura)
    {
        $fatura->load('itens', 'empresa');
        $emissor = ConfiguracaoEmissor::atual();

        return view('faturas.show', compact('fatura', 'emissor'));
    }

    /**
     * Formulário de edição - permite corrigir qualquer campo (mês, itens,
     * datas, taxas...) caso tenha havido algum erro na emissão.
     */
    public function edit(Fatura $fatura)
    {
        $fatura->load('itens');
        $empresas = Empresa::orderBy('nome')->get();

        return view('faturas.edit', compact('fatura', 'empresas'));
    }

    /**
     * Atualiza a fatura e recalcula tudo a partir dos itens editados.
     */
    public function update(Request $request, Fatura $fatura)
    {
        $dados = $this->validarFatura($request);

        DB::transaction(function () use ($dados, $fatura) {
            $calculo = FaturaCalculoService::calcularFatura(
                $dados['itens'],
                (float) $dados['taxa_retencao'],
                (float) ($dados['valor_imposto_cativo'] ?? 0)
            );

            $fatura->update([
                'empresa_id' => $dados['empresa_id'],
                'data_emissao' => $dados['data_emissao'],
                'data_vencimento' => $dados['data_vencimento'],
                'data_ref_doc' => $dados['data_ref_doc'] ?? null,
                'mes_referencia' => $dados['mes_referencia'],
                'observacao' => $dados['observacao'] ?: $this->observacaoPadrao($dados['mes_referencia']),
                'regime' => $dados['regime'] ?? 'Geral',
                'taxa_retencao' => $dados['taxa_retencao'],
                'taxa_iva' => $dados['taxa_iva'] ?? 0,
                'subtotal' => $calculo['subtotal'],
                'valor_desconto' => $calculo['valor_desconto'],
                'valor_iva' => $calculo['valor_iva'],
                'valor_imposto_cativo' => $dados['valor_imposto_cativo'] ?? 0,
                'valor_retencao_fonte' => $calculo['valor_retencao_fonte'],
                'total_sem_retencao' => $calculo['total_sem_retencao'],
                'total_iliquido' => $calculo['total_iliquido'],
                'total_kz' => $calculo['total_kz'],
            ]);

            // Substitui os itens (mais simples e seguro do que fazer diff)
            $fatura->itens()->delete();
            foreach ($calculo['itens'] as $item) {
                $fatura->itens()->create($item);
            }
        });

        return redirect()
            ->route('faturas.show', $fatura)
            ->with('sucesso', "Fatura {$fatura->numero} atualizada com sucesso.");
    }

    public function destroy(Fatura $fatura)
    {
        $fatura->delete();

        return redirect()->route('faturas.index')->with('sucesso', 'Fatura removida.');
    }

    /**
     * Endpoint AJAX opcional: recalcula os totais em tempo real no formulário
     * (chamado via fetch/JS quando o utilizador altera itens ou taxas),
     * sem gravar nada na base de dados.
     */
    public function preCalcular(Request $request)
    {
        $dados = $request->validate([
            'itens' => 'required|array|min:1',
            'itens.*.preco_unitario' => 'required|numeric|min:0',
            'itens.*.quantidade' => 'required|numeric|min:0.01',
            'itens.*.desconto' => 'nullable|numeric|min:0',
            'itens.*.taxa_iva' => 'nullable|numeric|min:0|max:100',
            'taxa_retencao' => 'required|numeric|min:0|max:99',
            'valor_imposto_cativo' => 'nullable|numeric|min:0',
        ]);

        $calculo = FaturaCalculoService::calcularFatura(
            $dados['itens'],
            (float) $dados['taxa_retencao'],
            (float) ($dados['valor_imposto_cativo'] ?? 0)
        );

        return response()->json($calculo);
    }

    // ==========================================================
    //  EXPORTAÇÕES: PDF / WORD / EXCEL
    // ==========================================================

    public function exportarPdf(Fatura $fatura)
    {
        $fatura->load('itens', 'empresa');
        $emissor = ConfiguracaoEmissor::atual();

        $pdf = Pdf::loadView('faturas.pdf', compact('fatura', 'emissor'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Fatura_{$this->nomeArquivo($fatura->numero)}.pdf");
    }

    public function exportarWord(Fatura $fatura)
    {
        $fatura->load('itens', 'empresa');
        $emissor = ConfiguracaoEmissor::atual();

        $phpWord = new PhpWord();
        $secao = $phpWord->addSection();

        $secao->addText($emissor->nome, ['bold' => true, 'size' => 14]);
        if ($emissor->nif) {
            $secao->addText('Contribuinte Nº: ' . $emissor->nif);
        }
        if ($emissor->endereco) {
            $secao->addText($emissor->endereco);
        }

        $secao->addTextBreak(1);
        $secao->addText('FACTURA ' . $fatura->numero, ['bold' => true, 'size' => 13]);
        $secao->addText('Cliente: ' . $fatura->empresa->nome);
        $secao->addText('Data de Emissão: ' . $fatura->data_emissao->format('Y-m-d'));
        $secao->addText('Data de Vencimento: ' . $fatura->data_vencimento->format('Y-m-d'));
        $secao->addText('Mês de Referência: ' . $fatura->mes_referencia_extenso);
        $secao->addTextBreak(1);

        $tabela = $secao->addTable(['borderSize' => 6, 'borderColor' => '999999', 'cellMargin' => 80]);

        $tabela->addRow();
        foreach (['Cód.', 'Descrição', 'Preço Uni', 'Qtd', 'Desc', 'Taxa %', 'Total S/Imp'] as $cabecalho) {
            $tabela->addCell(1600)->addText($cabecalho, ['bold' => true]);
        }

        foreach ($fatura->itens as $item) {
            $tabela->addRow();
            $tabela->addCell(1600)->addText($item->cod_produto ?? '-');
            $tabela->addCell(1600)->addText($item->descricao);
            $tabela->addCell(1600)->addText(number_format($item->preco_unitario, 2, ',', '.'));
            $tabela->addCell(1600)->addText(number_format($item->quantidade, 2, ',', '.'));
            $tabela->addCell(1600)->addText(number_format($item->desconto, 2, ',', '.'));
            $tabela->addCell(1600)->addText(number_format($item->taxa_iva, 2, ',', '.'));
            $tabela->addCell(1600)->addText(number_format($item->total_sem_imposto, 2, ',', '.'));
        }

        $secao->addTextBreak(1);
        $secao->addText('Total Ilíquido: ' . number_format($fatura->total_iliquido, 2, ',', '.') . ' Kz');
        $secao->addText('Total Retenção na Fonte: ' . number_format($fatura->valor_retencao_fonte, 2, ',', '.') . ' Kz');
        $secao->addText('Total Sem Retenção: ' . number_format($fatura->total_sem_retencao, 2, ',', '.') . ' Kz');
        $secao->addText('Total (Kz): ' . number_format($fatura->total_kz, 2, ',', '.'), ['bold' => true]);

        $nomeArquivo = "Fatura_{$this->nomeArquivo($fatura->numero)}.docx";
        $caminhoTemp = storage_path('app/' . $nomeArquivo);

        $escritor = WordIOFactory::createWriter($phpWord, 'Word2007');
        $escritor->save($caminhoTemp);

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
    }

    public function exportarExcel(Fatura $fatura)
    {
        $fatura->load('itens', 'empresa');
        $emissor = ConfiguracaoEmissor::atual();

        $planilha = new Spreadsheet();
        $folha = $planilha->getActiveSheet();
        $folha->setTitle('Fatura');

        $folha->setCellValue('A1', $emissor->nome);
        $folha->setCellValue('A2', 'Contribuinte Nº: ' . $emissor->nif);
        $folha->setCellValue('A4', 'FACTURA ' . $fatura->numero);
        $folha->setCellValue('A5', 'Cliente: ' . $fatura->empresa->nome);
        $folha->setCellValue('A6', 'Data Emissão: ' . $fatura->data_emissao->format('Y-m-d'));
        $folha->setCellValue('B6', 'Data Vencimento: ' . $fatura->data_vencimento->format('Y-m-d'));
        $folha->setCellValue('C6', 'Mês Ref.: ' . $fatura->mes_referencia_extenso);

        $linha = 8;
        $cabecalhos = ['Cód.', 'Descrição', 'Preço Uni', 'Unid.', 'Qtd', 'Desc', 'Taxa %', 'Total S/Imp'];
        foreach ($cabecalhos as $indice => $texto) {
            $folha->setCellValueByColumnAndRow($indice + 1, $linha, $texto);
        }

        foreach ($fatura->itens as $item) {
            $linha++;
            $folha->setCellValueByColumnAndRow(1, $linha, $item->cod_produto);
            $folha->setCellValueByColumnAndRow(2, $linha, $item->descricao);
            $folha->setCellValueByColumnAndRow(3, $linha, (float) $item->preco_unitario);
            $folha->setCellValueByColumnAndRow(4, $linha, $item->unidade);
            $folha->setCellValueByColumnAndRow(5, $linha, (float) $item->quantidade);
            $folha->setCellValueByColumnAndRow(6, $linha, (float) $item->desconto);
            $folha->setCellValueByColumnAndRow(7, $linha, (float) $item->taxa_iva);
            $folha->setCellValueByColumnAndRow(8, $linha, (float) $item->total_sem_imposto);
        }

        $linha += 2;
        $folha->setCellValueByColumnAndRow(1, $linha, 'Total Ilíquido');
        $folha->setCellValueByColumnAndRow(2, $linha, (float) $fatura->total_iliquido);
        $linha++;
        $folha->setCellValueByColumnAndRow(1, $linha, 'Total Retenção na Fonte');
        $folha->setCellValueByColumnAndRow(2, $linha, (float) $fatura->valor_retencao_fonte);
        $linha++;
        $folha->setCellValueByColumnAndRow(1, $linha, 'Total Sem Retenção');
        $folha->setCellValueByColumnAndRow(2, $linha, (float) $fatura->total_sem_retencao);
        $linha++;
        $folha->setCellValueByColumnAndRow(1, $linha, 'Total (Kz)');
        $folha->setCellValueByColumnAndRow(2, $linha, (float) $fatura->total_kz);

        $nomeArquivo = "Fatura_{$this->nomeArquivo($fatura->numero)}.xlsx";
        $caminhoTemp = storage_path('app/' . $nomeArquivo);

        (new Xlsx($planilha))->save($caminhoTemp);

        return response()->download($caminhoTemp)->deleteFileAfterSend(true);
    }

    // ==========================================================
    //  Auxiliares privados
    // ==========================================================

    private function validarFatura(Request $request): array
    {
        return $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'data_emissao' => 'required|date',
            'data_vencimento' => 'required|date',
            'data_ref_doc' => 'nullable|string|max:100',
            'mes_referencia' => 'required|date_format:Y-m',
            'observacao' => 'nullable|string',
            'regime' => 'nullable|string|max:50',
            'taxa_retencao' => 'required|numeric|min:0|max:99',
            'taxa_iva' => 'nullable|numeric|min:0|max:100',
            'valor_imposto_cativo' => 'nullable|numeric|min:0',
            'itens' => 'required|array|min:1',
            'itens.*.cod_produto' => 'nullable|string|max:50',
            'itens.*.descricao' => 'required|string|max:255',
            'itens.*.preco_unitario' => 'required|numeric|min:0',
            'itens.*.unidade' => 'nullable|string|max:20',
            'itens.*.quantidade' => 'required|numeric|min:0.01',
            'itens.*.desconto' => 'nullable|numeric|min:0',
            'itens.*.taxa_iva' => 'nullable|numeric|min:0|max:100',
        ]);
    }

    private function observacaoPadrao(string $mesReferencia): string
    {
        [$ano, $mes] = explode('-', $mesReferencia);
        $meses = [
            1 => 'JANEIRO', 2 => 'FEVEREIRO', 3 => 'MARÇO', 4 => 'ABRIL',
            5 => 'MAIO', 6 => 'JUNHO', 7 => 'JULHO', 8 => 'AGOSTO',
            9 => 'SETEMBRO', 10 => 'OUTUBRO', 11 => 'NOVEMBRO', 12 => 'DEZEMBRO',
        ];

        return 'FACTURA REFERENTE AO MÊS DE ' . ($meses[(int) $mes] ?? '') . ' ' . $ano;
    }

    private function nomeArquivo(string $numero): string
    {
        return str_replace(['/', ' '], '-', $numero);
    }
}
