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

    @if(session('error'))
<div
    x-data="{ show: true }"
    x-show="show"
    x-init="setTimeout(() => show = false, 9000)"
    class="fixed top-4 right-4 z-50 bg-red-600 text-white px-4 py-3 rounded-lg shadow-lg"
>
    {{ session('error') }}
</div>
@endif

    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-100">
            {{ __('Investimentos') }}
        </h2>
    </x-slot>

    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6">
       <div class="flex justify-between gap-2">
        <h4 class="text-[20px] font-bold">
            Investimentos: R$ {{ $totalInvestido > 0 ? number_format($totalInvestido / 100, 2, ',', '.') : '0,00' }}
        </h4>
        <x-primary-button
            x-data=""
            x-on:click="$dispatch('open-modal', 'adicionar-investimento')"
        >Adicionar Investimento</x-primary-button>
       </div>

       {{-- resumo mensal --}}
       <div class="mt-4 flex flex-col sm:flex-row gap-4">
           <div class="text-sm text-gray-300">
               Valor de Reserva Disponível: <span class="text-blue-400 font-semibold">
                   R$ {{ isset($valorCalculadoDaReserva) ? number_format($valorCalculadoDaReserva / 100, 2, ',', '.') : '0,00' }}
               </span>
           </div>
           <div class="text-sm text-gray-300">
               Ganhos Mensais Projetados: <span class="text-emerald-400 font-semibold">
                   R$ {{ isset($ganhosMemais) ? number_format($ganhosMemais / 100, 2, ',', '.') : '0,00' }}
               </span>
           </div>
       </div>

       <x-investimentos-table :investimentos="$investimentos" />
    </div>

    <!---Modal adiciona investimento -->
    <x-modal name="adicionar-investimento" :show="false" maxWidth="2xl">
    <div class="p-6">
        <h2 class="text-lg font-medium">
            Adicionar Investimento
        </h2>

        <form method="POST" action="{{ route('investimento.store') }}">
            @csrf

           <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    
                {{-- Campo 1 - Nome --}}
                <div class="md:col-span-2">
                    <x-input-label for="nome_do_investimento" value="Nome do Investimento" />
                    <x-text-input id="nome_do_investimento" name="nome_do_investimento" type="text" class="mt-1 block w-full" placeholder="ex: Fundo de Renda Fixa" />
                </div>

                {{-- Campo 2 - Valor --}}
                <div>
                    <x-input-label for="valor_de_reserva" value="Valor Investido" />
                    <x-text-input id="valor_de_reserva" name="valor_de_reserva" type="text" class="mt-1 block w-full" placeholder="0,00" />
                </div>

                {{-- Campo 3 - Porcentagem --}}
                <div>
                    <x-input-label for="porcetagem_de_valorizacao" value="% Valorização Mensal" />
                    <x-text-input id="porcetagem_de_valorizacao" name="porcetagem_de_valorizacao" type="number" step="0.01" class="mt-1 block w-full" placeholder="0,00" />
                </div>

           </div>
            
            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'adicionar-investimento')">
                    Cancelar
                </x-secondary-button>

                <x-primary-button class="ml-3">
                    Salvar
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>

<script>
    const inputValor = document.getElementById('valor_de_reserva');

    if (inputValor) {
        inputValor.addEventListener('input', function (e) {
            let value = e.target.value;
            value = value.replace(/\D/g, "");
            value = (value / 100).toFixed(2) + "";
            value = value.replace(".", ",");
            value = value.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
            value = value.replace(/(\d)(\d{3}),/g, "$1.$2,");
            e.target.value = value ? 'R$ ' + value : '';
        });
    }
</script>
</x-app-layout>