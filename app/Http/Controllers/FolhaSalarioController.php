<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\FolhaSalario;
use App\Models\FolhaSalarioItem;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class FolhaSalarioController extends Controller
{
    /**
     * Lista de folhas de salário geradas
     */
    public function index()
    {
        $folhas = FolhaSalario::with(['empresa', 'itens'])
            ->orderBy('mes', 'desc')
            ->paginate(15);

        return view('folhas-salario.index', compact('folhas'));
    }

    /**
     * Formulário de criação — carrega empresas e funcionários
     */
    public function create()
    {
        $empresas = Empresa::with([
            'funcionarios' => function ($q) {
                $q->where('ativo', true)->orderBy('nome');
            }
        ])->orderBy('nome')->get();

        $fsConfig = session('fs_config', []);

        $funcionariosMap = $empresas->mapWithKeys(fn($e) => [
            $e->id => $e->funcionarios->map(fn($f) => [
                'id'                => $f->id,
                'nome'              => $f->nome,
                'categoria'         => $f->cargo ?? $f->categoria ?? '—',
                'salario_base'      => (float) ($f->salario           ?? 0),
                'transporte'        => (float) ($f->sub_transporte     ?? 0),
                'alimentacao'       => (float) ($f->sub_alimentacao    ?? 0),
                'abono'             => (float) ($f->abono_falta        ?? 0),
                'irt'               => (float) ($f->irt                ?? 0),
                'faltas'            => (float) ($f->faltas             ?? 0),
                'outros_descontos'  => (float) ($f->outros_descontos   ?? 0),
                'horas_extras_perc' => (float) ($f->horas_extras_perc  ?? 0),
            ])->values()
        ]);

        $empresasJson = $empresas->map(fn($e) => [
            'id'       => $e->id,
            'nome'     => $e->nome,
            'logotipo' => $e->logo ? asset('storage/' . $e->logo) : null,
            'nif'      => $e->nif,
        ]);

        return view('folhas-salario.create', compact(
            'empresas', 'fsConfig', 'funcionariosMap', 'empresasJson'
        ));
    }

    /**
     * Guardar predefinição de subsídios de uma empresa (sessão)
     */
    public function guardarConfig(Request $request)
    {
        $data = $request->validate([
            'empresa_id'        => 'required|exists:empresas,id',
            'transporte'        => 'required|numeric|min:0',
            'alimentacao'       => 'required|numeric|min:0',
            'abono'             => 'required|numeric|min:0',
            'faltas'            => 'required|numeric|min:0',
            'outros_descontos'  => 'required|numeric|min:0',
            'horas_extras_perc' => 'required|numeric|min:0|max:500',
        ]);

        $config = session('fs_config', []);
        $config[$data['empresa_id']] = [
            'transporte'        => $data['transporte'],
            'alimentacao'       => $data['alimentacao'],
            'abono'             => $data['abono'],
            'faltas'            => $data['faltas'],
            'outros_descontos'  => $data['outros_descontos'],
            'horas_extras_perc' => $data['horas_extras_perc'],
        ];
        session(['fs_config' => $config]);

        return response()->json(['success' => true]);
    }

    /**
     * Guardar folha de salário gerada
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'empresa_id'                       => 'required|exists:empresas,id',
            'mes'                              => 'required|date_format:Y-m',
            'funcionarios'                     => 'required|array',
            'funcionarios.*.id'                => 'required|integer',
            'funcionarios.*.salario_base'      => 'required|numeric|min:0',
            'funcionarios.*.transporte'        => 'required|numeric|min:0',
            'funcionarios.*.alimentacao'       => 'required|numeric|min:0',
            'funcionarios.*.abono'             => 'required|numeric|min:0',
            'funcionarios.*.irt'               => 'required|numeric|min:0',
            'funcionarios.*.faltas'            => 'nullable|numeric|min:0',
            'funcionarios.*.outros_descontos'  => 'nullable|numeric|min:0',
            'funcionarios.*.horas_extras_perc' => 'nullable|numeric|min:0|max:500',
        ]);

        // Criar ou actualizar cabeçalho da folha
        $folha = FolhaSalario::updateOrCreate(
            [
                'empresa_id' => $data['empresa_id'],
                'mes'        => $data['mes'] . '-01',
            ],
            ['gerado_em' => now()]
        );

        // Apagar itens antigos e recriar
        $folha->itens()->delete();

        foreach ($data['funcionarios'] as $f) {
            $sb         = (float) ($f['salario_base']      ?? 0);
            $trans      = (float) ($f['transporte']         ?? 0);
            $alim       = (float) ($f['alimentacao']        ?? 0);
            $abono      = (float) ($f['abono']              ?? 0);
            $hexPerc    = (float) ($f['horas_extras_perc']  ?? 0);
            $diasFalta  = (float) ($f['faltas']             ?? 0);
            $outrosDesc = (float) ($f['outros_descontos']   ?? 0);
            $irt        = (float) ($f['irt']                ?? 0);

            // Horas extras = SB × (% / 100)
            $hextras    = $sb * ($hexPerc / 100);

            // Salário bruto = SB + subsídios + horas extras
            $bruto      = $sb + $trans + $alim + $abono + $hextras;

            // Desconto por falta = (SB / 30) × dias
            $descFaltas = ($sb / 30) * $diasFalta;

            // INSS
            $inss3 = $sb * 0.03;
            $inss8 = $sb * 0.08;

            // Salário líquido = bruto − INSS 3% − IRT − desc.faltas − outros descontos
            $liquido = $bruto - $inss3 - $irt - $descFaltas - $outrosDesc;

            $folha->itens()->create([
                'funcionario_id'    => $f['id'],
                'salario_base'      => $sb,
                'sub_transporte'    => $trans,
                'sub_alimentacao'   => $alim,
                'abono_falta'       => $abono,
                'horas_extras_perc' => $hexPerc,
                'horas_extras_val'  => $hextras,
                'faltas'            => $diasFalta,
                'desc_faltas'       => $descFaltas,
                'outros_descontos'  => $outrosDesc,
                'salario_bruto'     => $bruto,
                'inss_3'            => $inss3,
                'inss_8'            => $inss8,
                'irt'               => $irt,
                'salario_liquido'   => $liquido,
            ]);
        }

        return response()->json(['success' => true, 'folha_id' => $folha->id]);
    }

    /**
     * Exportar folha em PDF, Word ou Excel
     */
    public function exportar(Request $request)
    {
        $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'mes'        => 'required|date_format:Y-m',
            'formato'    => 'required|in:pdf,word,excel',
        ]);

        $empresa = Empresa::with([
            'funcionarios' => fn($q) => $q->where('ativo', true)
        ])->findOrFail($request->empresa_id);

        $mes     = $request->mes;
        $formato = $request->formato;

        $folha = FolhaSalario::with('itens.funcionario')
            ->where('empresa_id', $empresa->id)
            ->where('mes', $mes . '-01')
            ->first();

        $funcionarios = $folha
            ? $folha->itens->map(fn($item) => [
                'nome'              => $item->funcionario->nome,
                'categoria'         => $item->funcionario->cargo ?? '—',
                'salario_base'      => (float) $item->salario_base,
                'transporte'        => (float) $item->sub_transporte,
                'alimentacao'       => (float) $item->sub_alimentacao,
                'abono'             => (float) $item->abono_falta,
                'horas_extras_perc' => (float) $item->horas_extras_perc,
                'horas_extras_val'  => (float) $item->horas_extras_val,
                'faltas'            => (float) $item->faltas,
                'desc_faltas'       => (float) $item->desc_faltas,
                'outros_descontos'  => (float) $item->outros_descontos,
                'bruto'             => (float) $item->salario_bruto,
                'inss3'             => (float) $item->inss_3,
                'inss8'             => (float) $item->inss_8,
                'irt'               => (float) $item->irt,
                'liquido'           => (float) $item->salario_liquido,
            ])
            : $empresa->funcionarios->map(function ($f) {
                $sb         = (float) ($f->salario         ?? 0);
                $trans      = (float) ($f->sub_transporte   ?? 0);
                $alim       = (float) ($f->sub_alimentacao  ?? 0);
                $abono      = (float) ($f->abono_falta      ?? 0);
                $irt        = (float) ($f->irt              ?? 0);
                $hexPerc    = 0.0;
                $diasFalta  = 0.0;
                $outrosDesc = 0.0;

                $hextras    = $sb * ($hexPerc / 100);
                $bruto      = $sb + $trans + $alim + $abono + $hextras;
                $descFaltas = ($sb / 30) * $diasFalta;
                $inss3      = $sb * 0.03;
                $inss8      = $sb * 0.08;
                $liquido    = $bruto - $inss3 - $irt - $descFaltas - $outrosDesc;

                return [
                    'nome'              => $f->nome,
                    'categoria'         => $f->cargo ?? '—',
                    'salario_base'      => $sb,
                    'transporte'        => $trans,
                    'alimentacao'       => $alim,
                    'abono'             => $abono,
                    'horas_extras_perc' => $hexPerc,
                    'horas_extras_val'  => $hextras,
                    'faltas'            => $diasFalta,
                    'desc_faltas'       => $descFaltas,
                    'outros_descontos'  => $outrosDesc,
                    'bruto'             => $bruto,
                    'inss3'             => $inss3,
                    'inss8'             => $inss8,
                    'irt'               => $irt,
                    'liquido'           => $liquido,
                ];
            });

        // Totais agregados para rodapé
        $totais = [
            'base'         => $funcionarios->sum('salario_base'),
            'transporte'   => $funcionarios->sum('transporte'),
            'alimentacao'  => $funcionarios->sum('alimentacao'),
            'abono'        => $funcionarios->sum('abono'),
            'horas_extras' => $funcionarios->sum('horas_extras_val'),
            'bruto'        => $funcionarios->sum('bruto'),
            'inss3'        => $funcionarios->sum('inss3'),
            'inss8'        => $funcionarios->sum('inss8'),
            'irt'          => $funcionarios->sum('irt'),
            'desc_faltas'  => $funcionarios->sum('desc_faltas'),
            'outros_desc'  => $funcionarios->sum('outros_descontos'),
            'liquido'      => $funcionarios->sum('liquido'),
        ];

        $nomesMes = [
            '01' => 'Janeiro',  '02' => 'Fevereiro', '03' => 'Março',
            '04' => 'Abril',    '05' => 'Maio',       '06' => 'Junho',
            '07' => 'Julho',    '08' => 'Agosto',     '09' => 'Setembro',
            '10' => 'Outubro',  '11' => 'Novembro',   '12' => 'Dezembro',
        ];
        [$ano, $numMes] = explode('-', $mes);
        $mesLabel = ($nomesMes[$numMes] ?? $numMes) . ' ' . $ano;

        $nomeFicheiro = 'folha-salario-' . $empresa->nome . '-' . $mes;

        return match ($formato) {
            'pdf'   => $this->exportarPdf($empresa, $funcionarios, $mesLabel, $nomeFicheiro, $totais),
            'excel' => $this->exportarExcel($empresa, $funcionarios, $mesLabel, $nomeFicheiro, $totais),
            'word'  => $this->exportarWord($empresa, $funcionarios, $mesLabel, $nomeFicheiro, $totais),
        };
    }

    /* ─────────────────────────────────────────
       PDF
    ───────────────────────────────────────── */
    private function exportarPdf($empresa, $funcionarios, $mesLabel, $nome, $totais)
    {
        $pdf = Pdf::loadView(
            'folhas-salario.pdf',
            compact('empresa', 'funcionarios', 'mesLabel', 'totais')
        )->setPaper('a3', 'landscape');

        return $pdf->download($nome . '.pdf');
    }

    /* ─────────────────────────────────────────
       EXCEL
    ───────────────────────────────────────── */
    private function exportarExcel($empresa, $funcionarios, $mesLabel, $nome, $totais)
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Folha de Salário');

        // Título
        $sheet->mergeCells('A1:P1');
        $sheet->setCellValue('A1', strtoupper($empresa->nome) . ' — Folha de Salário — ' . $mesLabel);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A1')->getAlignment()
              ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Linha vazia
        $sheet->mergeCells('A2:P2');

        // Cabeçalhos
        $headers = [
            'Nº', 'Nome', 'Categoria',
            'Sal. Base', 'Transporte', 'Alimentação', 'Abono', 'H. Extras (%)', 'H. Extras (val.)',
            'Sal. Bruto',
            'INSS 3%', 'INSS 8%', 'IRT', 'Desc. Faltas', 'Outros Desc.',
            'Sal. Líquido',
        ];
        foreach ($headers as $col => $h) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . '3';
            $sheet->setCellValue($cell, $h);
            $sheet->getStyle($cell)->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($cell)->getFill()
                  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                  ->getStartColor()->setARGB('FF1a3c5e');
            $sheet->getStyle($cell)->getAlignment()
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                  ->setWrapText(true);
        }
        $sheet->getRowDimension('3')->setRowHeight(30);

        // Dados
        $row = 4;
        foreach ($funcionarios as $i => $f) {
            $cols = [
                $i + 1,
                $f['nome'],
                $f['categoria'],
                $f['salario_base'],
                $f['transporte'],
                $f['alimentacao'],
                $f['abono'],
                $f['horas_extras_perc'],
                $f['horas_extras_val'],
                $f['bruto'],
                $f['inss3'],
                $f['inss8'],
                $f['irt'],
                $f['desc_faltas'],
                $f['outros_descontos'],
                $f['liquido'],
            ];
            foreach ($cols as $col => $val) {
                $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . $row;
                $sheet->setCellValue($cell, $val);
                if ($col > 2) {
                    $sheet->getStyle($cell)->getNumberFormat()
                          ->setFormatCode('#,##0.00');
                }
            }
            // Linhas alternadas
            if ($i % 2 === 0) {
                $sheet->getStyle('A' . $row . ':P' . $row)->getFill()
                      ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                      ->getStartColor()->setARGB('FFF1F5F9');
            }
            $row++;
        }

        // Linha de totais
        $totaisArr = [
            '', 'TOTAL GERAL', '',
            $totais['base'],
            $totais['transporte'],
            $totais['alimentacao'],
            $totais['abono'],
            '',
            $totais['horas_extras'],
            $totais['bruto'],
            $totais['inss3'],
            $totais['inss8'],
            $totais['irt'],
            $totais['desc_faltas'],
            $totais['outros_desc'],
            $totais['liquido'],
        ];
        foreach ($totaisArr as $col => $val) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . $row;
            $sheet->setCellValue($cell, $val !== '' ? $val : '');
            $sheet->getStyle($cell)->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($cell)->getFill()
                  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                  ->getStartColor()->setARGB('FF1a3c5e');
            if ($col > 2 && $val !== '') {
                $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('#,##0.00');
            }
        }

        // Auto width
        foreach (range(1, 16) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $path   = tempnam(sys_get_temp_dir(), 'folha') . '.xlsx';
        $writer->save($path);

        return response()->download($path, $nome . '.xlsx')->deleteFileAfterSend(true);
    }

    /* ─────────────────────────────────────────
       WORD
    ───────────────────────────────────────── */
    private function exportarWord($empresa, $funcionarios, $mesLabel, $nome, $totais)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(8);

        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'pageSizeW'   => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(42.0),
            'pageSizeH'   => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(29.7),
            'marginLeft'  => 500,
            'marginRight' => 500,
            'marginTop'   => 700,
            'marginBottom'=> 700,
        ]);

        // Título
        $section->addText(
            strtoupper($empresa->nome),
            ['bold' => true, 'size' => 14, 'color' => '1a3c5e'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
        $section->addText(
            'Folha de Salário — ' . $mesLabel,
            ['size' => 11, 'color' => '444444'],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );
        $section->addTextBreak(1);

        $table = $section->addTable([
            'borderSize'  => 6,
            'borderColor' => 'cccccc',
            'cellMargin'  => 50,
            'unit'        => \PhpOffice\PhpWord\Style\Table::WIDTH_PERCENT,
            'width'       => 100 * 50,
        ]);

        $headers = [
            'Nº', 'Nome', 'Categoria',
            'Sal. Base', 'Transp.', 'Aliment.', 'Abono', 'H.Ext.%', 'H.Ext.val.',
            'Bruto',
            'INSS 3%', 'INSS 8%', 'IRT', 'Desc.Falt.', 'Outros',
            'Líquido',
        ];

        $table->addRow(400);
        foreach ($headers as $h) {
            $table->addCell(null, ['bgColor' => '1a3c5e'])->addText(
                $h,
                ['bold' => true, 'color' => 'FFFFFF', 'size' => 7],
                ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
            );
        }

        $fmt = fn($v) => number_format((float) $v, 2, ',', '.');

        foreach ($funcionarios as $i => $f) {
            $bgColor = ($i % 2 === 0) ? [] : ['bgColor' => 'F8FAFC'];
            $table->addRow();
            $cells = [
                [$i + 1,                              false],
                [$f['nome'],                           false],
                [$f['categoria'],                      false],
                [$fmt($f['salario_base']),             true],
                [$fmt($f['transporte']),               true],
                [$fmt($f['alimentacao']),              true],
                [$fmt($f['abono']),                    true],
                [$fmt($f['horas_extras_perc']) . '%',  true],
                [$fmt($f['horas_extras_val']),         true],
                [$fmt($f['bruto']),                    true],
                [$fmt($f['inss3']),                    true],
                [$fmt($f['inss8']),                    true],
                [$fmt($f['irt']),                      true],
                [$fmt($f['desc_faltas']),              true],
                [$fmt($f['outros_descontos']),         true],
                [$fmt($f['liquido']),                  true],
            ];
            foreach ($cells as [$val, $right]) {
                $table->addCell(null, $bgColor)->addText(
                    (string) $val,
                    ['size' => 7],
                    ['alignment' => $right
                        ? \PhpOffice\PhpWord\SimpleType\Jc::RIGHT
                        : \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
                );
            }
        }

        // Linha de totais
        $table->addRow(400);
        $totalCells = [
            ['',                              false],
            ['TOTAL GERAL',                   false],
            ['',                              false],
            [$fmt($totais['base']),           true],
            [$fmt($totais['transporte']),     true],
            [$fmt($totais['alimentacao']),    true],
            [$fmt($totais['abono']),          true],
            ['',                              true],
            [$fmt($totais['horas_extras']),   true],
            [$fmt($totais['bruto']),          true],
            [$fmt($totais['inss3']),          true],
            [$fmt($totais['inss8']),          true],
            [$fmt($totais['irt']),            true],
            [$fmt($totais['desc_faltas']),    true],
            [$fmt($totais['outros_desc']),    true],
            [$fmt($totais['liquido']),        true],
        ];
        foreach ($totalCells as [$val, $right]) {
            $table->addCell(null, ['bgColor' => '1a3c5e'])->addText(
                (string) $val,
                ['bold' => true, 'color' => 'FFFFFF', 'size' => 7],
                ['alignment' => $right
                    ? \PhpOffice\PhpWord\SimpleType\Jc::RIGHT
                    : \PhpOffice\PhpWord\SimpleType\Jc::LEFT]
            );
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $path      = tempnam(sys_get_temp_dir(), 'folha') . '.docx';
        $objWriter->save($path);

        return response()->download($path, $nome . '.docx')->deleteFileAfterSend(true);
    }

    /**
     * Ver detalhe de uma folha guardada
     */
    public function show($id)
    {
        $folha = FolhaSalario::with(['empresa', 'itens.funcionario'])->findOrFail($id);
        return view('folhas-salario.show', compact('folha'));
    }
}