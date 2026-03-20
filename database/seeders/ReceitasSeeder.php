<?php

namespace Database\Seeders;

use App\Models\Receitas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReceitasSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            return;
        }

        $receitasData = [
            ['name' => 'Salário', 'description' => 'Salário mensal', 'valor_da_receita' => 500000, 'is_fixed' => true, 'duracao_meses' => 12],
            ['name' => 'Freelance', 'description' => 'Trabalhos freelance', 'valor_da_receita' => 150000, 'is_fixed' => false, 'duracao_meses' => null],
        ];

        foreach ($receitasData as $receita) {
            for ($mes = 1; $mes <= 12; $mes++) {
                Receitas::create([
                    'name' => $receita['name'],
                    'description' => $receita['description'],
                    'valor_da_receita' => $receita['valor_da_receita'],
                    'user_id' => $user->id,
                    'is_fixed' => $receita['is_fixed'],
                    'duracao_meses' => $receita['duracao_meses'],
                    'data' => now()->year(2026)->month($mes)->startOfMonth(),
                ]);
            }
        }
    }
}
