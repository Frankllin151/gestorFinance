<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-100">
            {{ __('Painel de Controle') }}
        </h2>
    </x-slot>

    {{-- Filtro de Ano --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-4 mb-6">
        <form method="GET" class="flex items-center gap-4">
            <label for="ano" class="text-sm text-gray-300 font-medium">Filtrar por Ano:</label>
            <select name="ano" id="ano" onchange="this.form.submit()"
                    class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-colors cursor-pointer">
                @foreach($anosDisponiveis as $ano)
                    <option value="{{ $ano }}" {{ $ano == $anoSelecionado ? 'selected' : '' }}>
                        {{ $ano }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Cards de resumo --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-emerald-600/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Receitas Totais</p>
                <p class="text-2xl font-bold text-gray-100 mt-0.5">R$ {{ number_format($totalReceitas / 100, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-rose-600/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Despesas Totais</p>
                <p class="text-2xl font-bold text-gray-100 mt-0.5">R$ {{ number_format($totalDespesas / 100, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-600/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8L5.257 19.242M5 7a2 2 0 100 4m0-4a2 2 0 110 4m6 0a2 2 0 100 4m0-4a2 2 0 110 4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Investimentos Totais</p>
                <p class="text-2xl font-bold text-gray-100 mt-0.5">R$ {{ number_format($totalInvestimentos / 100, 2, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-amber-600/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Reserva Disponível</p>
                <p class="text-2xl font-bold text-gray-100 mt-0.5">R$ {{ number_format($reservaDisponivel / 100, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Saldo Líquido --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 mb-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Receita Anual</p>
                <p class="text-3xl font-bold {{ $saldoLiquido >= 0 ? 'text-emerald-400' : 'text-rose-400' }} mt-1">
                    R$ {{ number_format($saldoLiquido / 100, 2, ',', '.') }}
                </p>
            </div>
            <div class="w-16 h-16 rounded-full {{ $saldoLiquido >= 0 ? 'bg-emerald-600/20' : 'bg-rose-600/20' }} flex items-center justify-center">
                <svg class="w-8 h-8 {{ $saldoLiquido >= 0 ? 'text-emerald-400' : 'text-rose-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $saldoLiquido >= 0 ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Gráfico de Receitas vs Despesas --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-100 mb-4">Receitas vs Despesas - {{ $anoSelecionado }}</h3>
        <canvas id="graficoMensal" width="400" height="200"></canvas>
    </div>

    {{-- Você está logado --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6">
        {{ __('Você está logado!') }}
    </div>

    {{-- Scripts para o gráfico --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('graficoMensal').getContext('2d');
            const dados = @json($dadosGrafico);

            const labels = dados.map(item => {
                const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                return meses[item.mes - 1];
            });

            const receitas = dados.map(item => item.receitas);
            const despesas = dados.map(item => item.despesas);
            const investimentos = dados.map(item => item.investimentos);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Receitas',
                        data: receitas,
                        backgroundColor: 'rgba(16, 185, 129, 0.6)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1
                    }, {
                        label: 'Despesas',
                        data: despesas,
                        backgroundColor: 'rgba(239, 68, 68, 0.6)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1
                    }, {
                        label: 'Investimentos',
                        data: investimentos,
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'R$ ' + value.toLocaleString('pt-BR', {minimumFractionDigits: 2});
                                },
                                color: '#9CA3AF'
                            },
                            grid: {
                                color: '#374151'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#9CA3AF'
                            },
                            grid: {
                                color: '#374151'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: '#9CA3AF'
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>