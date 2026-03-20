<x-app-layout>
    {{-- feedback toast shown after create --}}
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg"
        >
            {{ session('success') }}
        </div>
    @endif

    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-100">
            {{ __('Distribuição') }}
        </h2>
    </x-slot>

    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6">
        <div class="flex justify-between gap-2">
            <h4 class="text-[20px] font-bold">Distribuições</h4>
            <x-primary-button
                x-data=""
                x-on:click="$dispatch('open-modal', 'adicionar-distribuicao')"
            >Adicionar</x-primary-button>
        </div>

        {{-- Totais anuais (10/30/20 rule) --}}
        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-800/60 p-4 rounded-lg">
                <p class="text-xs text-gray-400">Despesas {{$totalDespesasPorcetagem ?? 0}}%</p>
                <p class="text-lg font-semibold text-emerald-400">R$ {{ number_format(($valorDespesasMensal ?? 0) / 100, 2, ',', '.') }}</p>
            </div>
            <div class="bg-gray-800/60 p-4 rounded-lg">
                <p class="text-xs text-gray-400">Qualidade de vida {{$totalQualidadePorcetagem ?? 0}}%</p>
                <p class="text-lg font-semibold text-indigo-400">R$ {{ number_format(($totalQualidadeMes ?? 0) / 100, 2, ',', '.') }}</p>
            </div>
            <div class="bg-gray-800/60 p-4 rounded-lg">
                <p class="text-xs text-gray-400">Reserva {{$totalReservaPorcetagem ?? 0}}%</p>
                <p class="text-lg font-semibold text-amber-400">R$ {{ number_format(($totalReservaMes ?? 0) / 100, 2, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-6">
            <x-distribuicao-table :distribuicoes="$distribuicoes ?? collect()" />
        </div>
    </div>

    <!-- Modal de adicionar -->
    <x-modal name="adicionar-distribuicao" :show="false" maxWidth="2xl">
        <div class="p-6">
            <h2 class="text-lg font-medium ">Adicionar Distribuição</h2>

            <form method="POST" action="{{ route('distribuicao.store') }}">
                @csrf

               <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Despesas 10% -->
        <div>
            <x-input-label for="despesas" value="Despesas (10%)" />
            <x-text-input id="despesas" name="despesas" type="text" class="mt-1 block w-full" />
        </div>

        <!-- Qualidade de vida 30% -->
        <div>
            <x-input-label for="qualidade_de_vida" value="Qualidade de Vida (30%)" />
            <x-text-input id="qualidade_de_vida" name="qualidade_de_vida" type="text" class="mt-1 block w-full" />
        </div>

        <!-- Reserva 20% -->
        <div>
            <x-input-label for="reserva" value="Reserva (20%)" />
            <x-text-input id="reserva" name="reserva" type="text" class="mt-1 block w-full" />
        </div>

    </div>
    <div class="mt-4">
        <x-input-label for="data" value="Data" />
        <x-text-input id="data" name="data" type="date" class="mt-1 block w-full" />
    </div>

            
                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close-modal', 'adicionar-distribuicao')">
                        Cancelar
                    </x-secondary-button>

                    <x-primary-button class="ml-3">
                        Salvar
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>

    
</x-app-layout>
