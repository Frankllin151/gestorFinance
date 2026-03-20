<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use App\Models\ModeloDistribuicao;
use App\Models\Receitas;
use App\Models\Investimento;

class ControllerInvestimento extends Controller
{
    public function indexInvestimento()
    {
        $userId = Auth::id();
        $ano = now()->year;
        
        // Buscar reserva mensal (orçamento de reserva)
        $receitaTotalMensal = Receitas::where('user_id', $userId)
            ->whereYear('data', date('Y'))
            ->whereMonth('data', date('m'))
            ->sum('valor_da_receita');
            
        $totalReserva = ModeloDistribuicao::where('user_id', $userId)
            ->whereYear('data', $ano)
            ->sum('reserva');
        
        $ValorReserva = floatval($receitaTotalMensal) * floatval($totalReserva / 100);
        
        // Buscar todos os investimentos do usuário
        $investimentos = Investimento::where('user_id', $userId)
              ->whereYear('updated_at', date('Y'))
            ->whereMonth('updated_at', date('m'))
            ->orderBy('updated_at', 'desc')
            ->get();
        $investimentos->makeHidden(['user_id', 'created_at', 'updated_at']);
        
        // Calcular totais
        $totalInvestido = $investimentos->sum('valor_de_reserva');
        $valorCalculadoDaReserva = max(0, $ValorReserva - $totalInvestido);
        // Ganhos mensais: soma de (valor_de_reserva * porcetagem_de_valorizacao / 100)
        $ganhosMemais = $investimentos->reduce(function ($carry, $inv) {
            return $carry + (floatval($inv->valor_de_reserva) * floatval($inv->porcetagem_de_valorizacao / 100));
        }, 0);
    
        return view('investimento', [
            'ValorReservaMes' => $ValorReserva,
            'investimentos' => $investimentos,
            'totalInvestido' => $totalInvestido,
            'valorCalculadoDaReserva' => $valorCalculadoDaReserva,
            "ganhosMemais" => $ganhosMemais,
        ]);
    }
    
    public function storeInvestimento(Request $request)
    {
        try {
            $request->merge([
                'user_id' => Auth::id(),
                'valor_de_reserva' => (int) str_replace(["R$", ".", ","], "", $request->input('valor_de_reserva')),
            ]);

            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'nome_do_investimento' => 'required|string|max:255',
                'valor_de_reserva' => 'required|integer|min:0',
                'porcetagem_de_valorizacao' => 'required|numeric|min:0|max:100',
            ]);

            $investimento = Investimento::create($validated);

            return redirect()->route('investimento.index')
                ->with('success', 'Investimento de R$ ' . number_format($investimento->valor_de_reserva / 100, 2, ',', '.') . ' cadastrado!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return back()->withErrors('Recurso não encontrado.');
        }
    }

    public function updateInvestimento(Request $request, $id)
    {
       

        try {
            $registro = Investimento::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $request->merge([
                'valor_de_reserva' => (int) str_replace(["R$", ".", ","], "", $request->input('valor_de_reserva')),
            ]);

            $validated = $request->validate([
                'nome_do_investimento' => ['required', 'string', 'max:255'],
                'valor_de_reserva' => ['required', 'integer', 'min:0'],
                'porcetagem_de_valorizacao' => ['required', 'numeric', 'min:0', 'max:100'],
            ]);

            $registro->update($validated);

            return redirect()
                ->route('investimento.index')
                ->with('success', 'Investimento atualizado com sucesso! Valor: R$ ' . number_format($registro->valor_de_reserva / 100, 2, ',', '.'));
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('investimento.index')
                ->with('error', 'Investimento não encontrado.');
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function destroyInvestimento($id)
    {
        try {
            $registro = Investimento::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $registro->delete();

            return redirect()
                ->route('investimento.index')
                ->with('success', 'Investimento deletado com sucesso! Nome: ' . $registro->nome_do_investimento);
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('investimento.index')
                ->with('error', 'Investimento não encontrado.');
        }
    }


}
