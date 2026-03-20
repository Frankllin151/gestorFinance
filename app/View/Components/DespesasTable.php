<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Despesas;
use Illuminate\Support\Facades\Auth;

class DespesasTable extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $despesas = Despesas::where('user_id', Auth::id())
            ->orderBy('updated_at', 'desc')
            ->get();
        $despesas->makeHidden(['user_id', 'created_at', 'updated_at']);
        return view('components.despesas-table', compact('despesas'));
    }
}
