<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use App\Models\Receitas;

class ControllerReceitas extends Controller
{
    public function indexReceita()
    {
        $receitaTotalAno = Receitas::whereYear('data', date('Y'));
        return view("receitas", ["Total_de_receitas_no_Ano" => $receitaTotalAno->sum("valor_da_receita")]);
    }

    public function storeReceita(Request $request)
    {
        
        try {
        $request->merge([
        'user_id' => Auth::id(),
        'valor_da_receita' => (int) str_replace(["R$", ".", ","], "", $request->input('valor_da_receita')),
        ]);


        $validacaoDado = $request->validate([
            'user_id' => 'required|exists:users,id',
            "name"      => "required|string|max:255",
            'description' => 'required|string|max:255',
            'valor_da_receita'     => 'required|integer|min:0',
            'duracao_meses' => [ 'integer', Rule::in([1, 2, 3, 6, 12, 24, 36, 48])],
            'is_fixed' => ['boolean', "nullable", Rule::in([true, false])],
            'data'      => 'required|date',
        ]);
        $receita = Receitas::create($validacaoDado);
        return redirect()->route('receitas.index')
        ->with('success', 'Receita de R$ ' . number_format($receita->valor_da_receita / 100, 2, ',', '.') . ' cadastrada!');
        
        } catch (ValidationException $e) {
            dd($e->errors());

        } catch (ModelNotFoundException $e) {
            return back()->withErrors('Recurso não encontrado.');
        }
    }

    public function updateReceita(Request $request, $id)
    {
      try {

        // 🔎 Buscar receita do usuário autenticado
        $receita = Receitas::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // 🔄 Converter valor monetário antes da validação
        $request->merge([
            'user_id' => Auth::id(),
            'valor_da_receita' => (int) str_replace(
                ["R$", ".", ","],
                "",
                $request->input('valor_da_receita')
            ),
        ]);

        // ✅ Validação
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'valor_da_receita' => ['required', 'integer', 'min:0'],
            'duracao_meses' => ['nullable', 'integer', 'min:1'],
            'is_fixed' => ['nullable', 'boolean', Rule::in([true, false])],
            'data' => ['required', 'date'],
        ]);

        // 💾 Update
        $receita->update($validated);

        return redirect()
            ->route('receitas.index')
            ->with('success', 'Receita atualizada com sucesso! Valor: R$ ' . number_format($receita->valor_da_receita / 100, 2, ',', '.'));

    } catch (ModelNotFoundException $e) {

        return redirect()
            ->route('receitas.index')
            ->with('error', 'Receita não encontrada.');

    } catch (ValidationException $e) {
        throw $e; // mantém o padrão do Laravel Breeze
    }
    }


    public function destroyReceita($id)
    {
        try {
            $receita = Receitas::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $receita->delete();

            return redirect()
                ->route('receitas.index')
                ->with('success', 'Receita deletada com sucesso! Nome: '. $receita->name);

        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('receitas.index')
                ->with('error', 'Receita não encontrada.');
        }
    }
}
