<?php

namespace Database\Seeders;

use App\Models\Investimento;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvestimentosSeeder extends Seeder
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

        $investimentos = [
            ['nome_do_investimento' => 'Fundo Imobiliário', 'valor_de_reserva' => 500000, 'porcetagem_de_valorizacao' => 8],
            ['nome_do_investimento' => 'Ações - BBAS3', 'valor_de_reserva' => 300000, 'porcetagem_de_valorizacao' => 12],
            ['nome_do_investimento' => 'Tesouro Direto', 'valor_de_reserva' => 200000, 'porcetagem_de_valorizacao' => 5],
            ['nome_do_investimento' => 'CDB', 'valor_de_reserva' => 150000, 'porcetagem_de_valorizacao' => 6],
        ];

        foreach ($investimentos as $investimento) {
            Investimento::create([
                'nome_do_investimento' => $investimento['nome_do_investimento'],
                'valor_de_reserva' => $investimento['valor_de_reserva'],
                'porcetagem_de_valorizacao' => $investimento['porcetagem_de_valorizacao'],
                'user_id' => $user->id,
            ]);
        }
    }
}
