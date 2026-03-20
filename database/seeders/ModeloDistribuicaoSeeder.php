<?php

namespace Database\Seeders;

use App\Models\ModeloDistribuicao;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModeloDistribuicaoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

       ModeloDistribuicao::create([
                'despesas' => 50,
                'qualidade_de_vida' => 30,
                'reserva' => 20,
                'user_id' => $user->id,
                'data' => now()->year(2026)->month()->startOfMonth(),
            ]);
    }
}
