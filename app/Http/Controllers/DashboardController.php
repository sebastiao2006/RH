<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\FolhaSalario;
use App\Models\Recibo;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $mesAtual = Carbon::now()->format('Y-m');

        // ── Totais gerais ──────────────────────────────────────────────
        $totalFolhas   = FolhaSalario::count();
        $totalRecibos  = Recibo::count();
        $totalEmpresas = Empresa::count();

        // Folhas e recibos do mês atual
        $folhasMesAtual  = FolhaSalario::where('mes', $mesAtual . '-01')->count();
        $recibosMesAtual = Recibo::where('mes', $mesAtual . '-01')->count();

        // ── Status por empresa ─────────────────────────────────────────
        // Para cada empresa: se já tem folha gerada no mês atual ou não
        $empresas = Empresa::withCount(['funcionarios' => fn($q) => $q->where('ativo', true)])
            ->get()
            ->map(function ($empresa) use ($mesAtual) {

                $folhaMesAtual = FolhaSalario::where('empresa_id', $empresa->id)
                    ->where('mes', $mesAtual . '-01')
                    ->first();

                $ultimaFolha = FolhaSalario::where('empresa_id', $empresa->id)
                    ->orderBy('mes', 'desc')
                    ->first();

                $totalFolhasEmpresa  = FolhaSalario::where('empresa_id', $empresa->id)->count();
                $totalRecibosEmpresa = Recibo::where('empresa_id', $empresa->id)->count();

                return [
                    'id'                   => $empresa->id,
                    'nome'                 => $empresa->nome,
                    'logo'                 => $empresa->logo,
                    'regime'               => $empresa->regime,
                    'funcionarios_ativos'  => $empresa->funcionarios_count,
                    'folha_mes_atual'      => $folhaMesAtual ? true : false,
                    'folha_mes_atual_data' => $folhaMesAtual?->gerado_em,
                    'ultima_folha_mes'     => $ultimaFolha ? Carbon::parse($ultimaFolha->mes)->format('m/Y') : null,
                    'total_folhas'         => $totalFolhasEmpresa,
                    'total_recibos'        => $totalRecibosEmpresa,
                ];
            });

        $empresasComFolha    = $empresas->where('folha_mes_atual', true)->count();
        $empresasSemFolha    = $empresas->where('folha_mes_atual', false)->count();

        // ── Folhas por mês (últimos 6 meses) para mini gráfico ────────
        $folhasPorMes = collect(range(5, 0))->map(function ($i) {
            $mes = Carbon::now()->subMonths($i);
            return [
                'mes'      => $mes->format('M/y'),
                'total'    => FolhaSalario::where('mes', $mes->format('Y-m') . '-01')->count(),
                'recibos'  => Recibo::where('mes', $mes->format('Y-m') . '-01')->count(),
            ];
        });

        return view('dashboard', compact(
            'totalFolhas',
            'totalRecibos',
            'totalEmpresas',
            'folhasMesAtual',
            'recibosMesAtual',
            'empresas',
            'empresasComFolha',
            'empresasSemFolha',
            'folhasPorMes',
            'mesAtual'
        ));
    }
}