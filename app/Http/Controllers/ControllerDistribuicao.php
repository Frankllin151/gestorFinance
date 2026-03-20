<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use App\Models\ModeloDistribuicao;
use App\Models\Receitas;
class ControllerDistribuicao extends Controller
{
    public function indexDistribuicao()
    {
        // carregar registros do usuário e somas anuais
        $userId = Auth::id();
        $distribuicoes = ModeloDistribuicao::where('user_id', $userId)
            ->orderBy('data', 'desc')
            ->get();
        $receitaTotalMensal = Receitas::where('user_id', $userId)
            ->whereYear('data', date('Y'))
            ->whereMonth('data', date('m'))
            ->sum('valor_da_receita');
        // totais por categoria no ano atual
        $ano = date('Y');
        // Despesas
        $totalDespesas = ModeloDistribuicao::where('user_id', $userId)
            ->whereYear('data', $ano)
            ->sum('despesas') ;
        // Qualidade de vida
        $totalQualidade = ModeloDistribuicao::where('user_id', $userId)
            ->whereYear('data', $ano)
            ->sum('qualidade_de_vida');
         // Reserva
        $totalReserva = ModeloDistribuicao::where('user_id', $userId)
            ->whereYear('data', $ano)
            ->sum('reserva');
       $ValorDespesas =   floatval($receitaTotalMensal) *  floatval($totalDespesas / 100 );
       $ValorQualiadade =  floatval($receitaTotalMensal) *  floatval($totalQualidade / 100 );
       $ValorReserva =  floatval($receitaTotalMensal) *  floatval($totalReserva / 100 );

 

       return view('distribuicao', [
            'distribuicoes' => $distribuicoes,
            'totalDespesasPorcetagem' => $totalDespesas,
            'totalQualidadePorcetagem' => $totalQualidade,
            'totalReservaPorcetagem' => $totalReserva,
            'valorDespesasMensal' => $ValorDespesas ,
            'totalQualidadeMes' => $ValorQualiadade,
            'totalReservaMes' => $ValorReserva,
        ]);
    }

    public function storeDistribuicao(Request $request)
    {
        try {
            $request->merge([
                'user_id' => Auth::id(),

            ]);

            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'despesas' => 'required|integer|min:0',
                'qualidade_de_vida' => 'required|integer|min:0',
                'reserva' => 'required|integer|min:0',
                'data' => 'required|date',
            ]);

            ModeloDistribuicao::create($validated);

            return redirect()->route('distribuicao.index')
                ->with('success', 'Distribuição cadastrada!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return back()->withErrors('Recurso não encontrado.');
        }
    }

    public function updateDistribuicao(Request $request, $id)
    {
        try {
            $registro = ModeloDistribuicao::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $request->merge([
                'despesas' => (int) str_replace(["R$", ".", ","], "", $request->input('despesas')),
                'qualidade_de_vida' => (int) str_replace(["R$", ".", ","], "", $request->input('qualidade_de_vida')),
                'reserva' => (int) str_replace(["R$", ".", ","], "", $request->input('reserva')),
            ]);

            $validated = $request->validate([
                'despesas' => ['required', 'integer', 'min:0'],
                'qualidade_de_vida' => ['required', 'integer', 'min:0'],
                'reserva' => ['required', 'integer', 'min:0'],
                'data' => ['required', 'date'],
            ]);

            $registro->update($validated);

            return redirect()
                ->route('distribuicao.index')
                ->with('success', 'Distribuição atualizada com sucesso!');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('distribuicao.index')
                ->with('error', 'Registro não encontrado.');
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function destroyDistribuicao($id)
    {
        try {
            $registro = ModeloDistribuicao::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $registro->delete();

            return redirect()
                ->route('distribuicao.index')
                ->with('success', 'Registro de distribuição deletado.');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('distribuicao.index')
                ->with('error', 'Registro não encontrado.');
        }
    }
}
