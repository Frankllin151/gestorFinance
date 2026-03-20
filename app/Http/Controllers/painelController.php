<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receitas;
use App\Models\Despesas;
use App\Models\Investimento;
use App\Models\ModeloDistribuicao;
use Illuminate\Support\Facades\Auth;

class painelController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Ano selecionado (padrão: ano atual)
        $anoSelecionado = $request->query->get('ano', now()->year);

        // Anos disponíveis: do ano de criação do usuário até 10 anos depois
        $anoCriacao = $user->created_at->year;
        $anosDisponiveis = range($anoCriacao, $anoCriacao + 10);

        // Calcular totais (sempre totais gerais, não filtrados por ano)
        $totalReceitas = Receitas::where('user_id', $userId)->sum('valor_da_receita');
        $totalDespesas = Despesas::where('user_id', $userId)->sum('valor_da_despesas');
        $totalInvestimentos = Investimento::where('user_id', $userId)->sum('valor_de_reserva');

        // Reserva disponível: reserva do modelo mais recente - investimentos
        $ultimaDistribuicao = ModeloDistribuicao::where('user_id', $userId)->latest('data')->first();
       
        $reservaTotal = $ultimaDistribuicao ? $ultimaDistribuicao->reserva : 0;
        $reservaDisponivel = floatval($reservaTotal) * floatval($totalReceitas / 100) - $totalInvestimentos;

        // Saldo líquido: receitas - despesas
        $saldoLiquido = $totalReceitas;

        // Dados para o gráfico: receitas e despesas por mês do ano selecionado
        $dadosGrafico = [];
        for ($mes = 1; $mes <= 12; $mes++) {
            $receitasMes = Receitas::where('user_id', $userId)
                ->whereYear('data', $anoSelecionado)
                ->whereMonth('data', $mes)
                ->sum('valor_da_receita') / 100; // dividir por 100 para reais
            $valorInvestimentosMes = Investimento::where('user_id', $userId)
                ->whereYear('updated_at', $anoSelecionado)
                ->whereMonth('updated_at', $mes)
                ->sum('valor_de_reserva') / 100; // dividir por 100 para reais

            $despesasMes = Despesas::where('user_id', $userId)
                ->whereYear('data', $anoSelecionado)
                ->whereMonth('data', $mes)
                ->sum('valor_da_despesas') / 100;

            $dadosGrafico[] = [
                'mes' => $mes,
                'receitas' => $receitasMes,
                'despesas' => $despesasMes,
                'investimentos' => $valorInvestimentosMes
            ];
        }

        return view('dashboard', compact(
            'totalReceitas',
            'totalDespesas',
            'totalInvestimentos',
            'reservaDisponivel',
            'saldoLiquido',
            'anoSelecionado',
            'anosDisponiveis',
            'dadosGrafico'
        ));
    }
}
