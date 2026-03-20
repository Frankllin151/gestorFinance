<?php

namespace Database\Seeders;

use App\Models\Despesas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DespesasSeeder extends Seeder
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

        $despesasData = [
            ['name' => 'Aluguel', 'description' => 'Aluguel do imóvel', 'valor_da_despesas' => 150000],
            ['name' => 'Alimentação', 'description' => 'Gastos com alimentação', 'valor_da_despesas' => 80000],
            ['name' => 'Transporte', 'description' => 'Uber, combustível, etc', 'valor_da_despesas' => 30000],
            ['name' => 'Internet', 'description' => 'Internet residencial', 'valor_da_despesas' => 12000],
            ['name' => 'Energia', 'description' => 'Conta de energia elétrica', 'valor_da_despesas' => 25000],
            ['name' => 'Streaming', 'description' => 'Serviços de streaming', 'valor_da_despesas' => 8000],
        ];

        foreach ($despesasData as $despesa) {
            for ($mes = 1; $mes <= 12; $mes++) {
                Despesas::create([
                    'name' => $despesa['name'],
                    'description' => $despesa['description'],
                    'valor_da_despesas' => $despesa['valor_da_despesas'],
                    'user_id' => $user->id,
                    'data' => now()->year(2026)->month($mes)->startOfMonth(),
                ]);
            }
        }
    }
}
