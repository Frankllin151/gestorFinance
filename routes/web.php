<?php

use App\Http\Controllers\ControllerReceitas;
use App\Http\Controllers\ControllerDistribuicao;
use App\Http\Controllers\ControllerDespesas;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerInvestimento;
use App\Http\Controllers\painelController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [painelController::class, 'index'])
->middleware(['auth', 'verified'])->name('dashboard');






// Rotas para receitas
Route::middleware("auth")->group(function(){
    Route::get("/dashboard/receitas", [ControllerReceitas::class, "indexReceita"])
    ->name("receitas.index");
    Route::post("/dashboard/receitas", [ControllerReceitas::class, "storeReceita"])
    ->name("receitas.store");
    Route::put("/dashboard/receitas/{id}", [ControllerReceitas::class, "updateReceita"])
    ->name("receitas.update");
    Route::delete("/dashboard/receitas/{id}", [ControllerReceitas::class, "destroyReceita"])
    ->name("receitas.destroy");
});

// Rotas para Distribuição
Route::middleware("auth")->group(function(){
  Route::get("/dashboard/distribuicao", [ControllerDistribuicao::class, "indexDistribuicao"])
      ->name("distribuicao.index");
  Route::post("/dashboard/distribuicao", [ControllerDistribuicao::class, "storeDistribuicao"])
      ->name("distribuicao.store");
  Route::put("/dashboard/distribuicao/{id}", [ControllerDistribuicao::class, "updateDistribuicao"])
      ->name("distribuicao.update");
  Route::delete("/dashboard/distribuicao/{id}", [ControllerDistribuicao::class, "destroyDistribuicao"])
      ->name("distribuicao.destroy");
});

//Rotas para Despesas 
Route::middleware("auth")->group(function(){
    Route::get("/dashboard/despesas", [ControllerDespesas::class, "indexDespesas"])->name("despesas.index");
    Route::post("/dashboard/despesas", [ControllerDespesas::class, "storeDespesa"])->name("despesas.store");
    Route::put("/dashboard/despesas/{id}", [ControllerDespesas::class, "updateDespesa"])->name("despesas.update");
    Route::delete("/dashboard/despesas/{id}", [ControllerDespesas::class, "destroyDespesa"])->name("despesas.destroy");
});

Route::middleware("auth")->group(function(){
    Route::get("/dashboard/investimento", [ControllerInvestimento::class, "indexInvestimento"])->name("investimento.index");
    Route::post("/dashboard/investimento", [ControllerInvestimento::class, "storeInvestimento"])->name("investimento.store");
    Route::put("/dashboard/investimento/{id}", [ControllerInvestimento::class, "updateInvestimento"])->name("investimento.update");
    Route::delete("/dashboard/investimento/{id}", [ControllerInvestimento::class, "destroyInvestimento"])->name("investimento.destroy");
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
