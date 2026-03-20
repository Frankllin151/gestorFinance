<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModeloDistribuicao;
use App\Models\Receitas;
use App\Models\Despesas;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class ControllerDespesas extends Controller
{
    public function indexDespesas()
    {
        $userId = Auth::id();

        // orçamento calculado através do modelo de distribuição + receita mensal
        $ano = now()->year;
        $totalDespesasPerc = ModeloDistribuicao::where('user_id', $userId)
            ->whereYear('data', $ano)
            ->sum('despesas');

        $receitaTotalMensal = Receitas::where('user_id', $userId)
            ->whereYear('data', date('Y'))
            ->whereMonth('data', date('m'))
            ->sum('valor_da_receita');
         

        $orcamento = floatval($receitaTotalMensal) * floatval($totalDespesasPerc / 100);

        // totais de despesas próprias
        $totalAno = Despesas::where('user_id', $userId)
            ->whereYear('data', date('Y'))
            ->sum('valor_da_despesas');

        $totalMes = Despesas::where('user_id', $userId)
            ->whereYear('data', date('Y'))
            ->whereMonth('data', date('m'))
            ->sum('valor_da_despesas');

        $restante = $orcamento - $totalMes;

        // lista de registros para a tabela
        $despesas = Despesas::where('user_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();
        $despesas->makeHidden(['user_id', 'created_at', 'updated_at']);

        return view('despesas', [
            'ValorDespesas' => $orcamento,
            'Total_de_despesas_no_Ano' => $totalAno,
            'despesas' => $despesas,
            'despesasMes' => $totalMes,
            'restante' => $restante,
        ]);
    }

    // ----------------------------------------------------------------
    // CRUD para despesas (baseado em ControllerReceitas)
    // ----------------------------------------------------------------

    public function storeDespesa(Request $request)
    {
        try {
            $request->merge([
                'user_id' => Auth::id(),
                'valor_da_despesas' => (int) str_replace(["R$", ".", ","], "", $request->input('valor_da_despesas')),
            ]);

            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'valor_da_despesas' => 'required|integer|min:0',
                'data' => 'required|date',
            ]);

            $despesa = Despesas::create($validated);

            return redirect()->route('despesas.index')
                ->with('success', 'Despesa de R$ ' . number_format($despesa->valor_da_despesas / 100, 2, ',', '.') . ' cadastrada!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (ModelNotFoundException $e) {
            return back()->withErrors('Recurso não encontrado.');
        }
    }

    public function updateDespesa(Request $request, $id)
    {
        try {
            $registro = Despesas::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $request->merge([
                'valor_da_despesas' => (int) str_replace(["R$", ".", ","], "", $request->input('valor_da_despesas')),
            ]);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'valor_da_despesas' => ['required', 'integer', 'min:0'],
                'data' => ['required', 'date'],
            ]);

            $registro->update($validated);

            return redirect()
                ->route('despesas.index')
                ->with('success', 'Despesa atualizada com sucesso! Valor: R$ ' . number_format($registro->valor_da_despesas / 100, 2, ',', '.'));
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('despesas.index')
                ->with('error', 'Despesa não encontrada.');
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function destroyDespesa($id)
    {
        try {
            $registro = Despesas::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $registro->delete();

            return redirect()
                ->route('despesas.index')
                ->with('success', 'Despesa deletada com sucesso! Nome: ' . $registro->name);
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('despesas.index')
                ->with('error', 'Despesa não encontrada.');
        }
    }
}

